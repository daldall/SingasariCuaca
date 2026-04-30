<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class WeatherController extends Controller
{
    public function index(WeatherService $weatherService): View
    {
        try {
            $forecast = $weatherService->getForecast();
        } catch (\RuntimeException $e) {
            return view('weather.config_required', [
                'message' => $e->getMessage(),
            ]);
        }

        $current = (array) (Arr::get($forecast, 'current', []) ?: Arr::get($forecast, 'current_weather', []));
        $weatherCode = Arr::get($current, 'weather_code') ?? Arr::get($current, 'weathercode');
        $weatherCode = is_numeric($weatherCode) ? (int) $weatherCode : 0;

        $visual = $weatherService->visualFromWeatherCode($weatherCode);

        $hourlyIndex = $weatherService->findHourlyIndex($forecast);
        $forecastStartIndex = $weatherService->findHourlyForecastStartIndex($forecast);
        $timezone = (string) Arr::get($forecast, 'timezone', config('weather.open_meteo.timezone', 'Asia/Jakarta'));

        $temperature = Arr::get($current, 'temperature_2m') ?? Arr::get($current, 'temperature');
        $windspeedKmh = Arr::get($current, 'wind_speed_10m') ?? Arr::get($current, 'windspeed');
        $currentTimeIso = Arr::get($current, 'time');

        $humidity = null;
        $windspeedFromHourly = null;

        if ($hourlyIndex !== null) {
            $humidity = Arr::get($forecast, "hourly.relative_humidity_2m.$hourlyIndex")
                ?? Arr::get($forecast, "hourly.relativehumidity_2m.$hourlyIndex");
            $windspeedFromHourly = Arr::get($forecast, "hourly.wind_speed_10m.$hourlyIndex")
                ?? Arr::get($forecast, "hourly.windspeed_10m.$hourlyIndex");
        }

        if ($humidity === null) {
            $humidity = Arr::get($current, 'relative_humidity_2m');
        }

        $effectiveWindKmh = is_numeric($windspeedKmh)
            ? (float) $windspeedKmh
            : (is_numeric($windspeedFromHourly) ? (float) $windspeedFromHourly : null);

        // 1) Status Jemur: rain 3 jam ke depan = 0
        $hourlyRain = Arr::get($forecast, 'hourly.rain', []);
        $startIndex = $forecastStartIndex ?? $hourlyIndex ?? 0;
        $next3HoursRain = is_array($hourlyRain) ? array_slice($hourlyRain, $startIndex, 3) : [];

        $jemurAman = count($next3HoursRain) > 0
            && collect($next3HoursRain)->every(fn ($v) => (float) $v <= 0.0);

        $statusJemur = $jemurAman ? 'AMAN UNTUK MENJEMUR' : 'HATI-HATI: POTENSI HUJAN';

        // 2) Status Semprot/Pupuk: windspeed < 15 km/jam
        $idealPupuk = $effectiveWindKmh !== null && $effectiveWindKmh < 15.0;
        $statusPupuk = $idealPupuk ? 'IDEAL UNTUK PEMUPUKAN' : 'TUNDA PEMUPUKAN';

        // 3) Peringatan dini
        $emergencyMode = $weatherCode > 60;

        // Tabel 6 jam ke depan
        $hourlyTimes = Arr::get($forecast, 'hourly.time', []);
        $hourlyTemps = Arr::get($forecast, 'hourly.temperature_2m', []);
        $hourlyCodes = Arr::get($forecast, 'hourly.weather_code', [])
            ?: Arr::get($forecast, 'hourly.weathercode', []);
        $hourlyProb = Arr::get($forecast, 'hourly.precipitation_probability', []);
        $hourlyShowers = Arr::get($forecast, 'hourly.showers', []);
        $hourlySnowfall = Arr::get($forecast, 'hourly.snowfall', []);

        $rows = [];
        for ($i = 0; $i < 6; $i++) {
            $idx = $startIndex + $i;
            $timeIso = is_array($hourlyTimes) ? ($hourlyTimes[$idx] ?? null) : null;
            if ($timeIso === null) {
                break;
            }

            $code = is_array($hourlyCodes) && isset($hourlyCodes[$idx]) && is_numeric($hourlyCodes[$idx])
                ? (int) $hourlyCodes[$idx]
                : null;

            $rowVisual = $weatherService->visualFromWeatherCode($code);

            $rainMm = 0.0;
            if (is_array($hourlyRain) && isset($hourlyRain[$idx])) {
                $rainMm += (float) $hourlyRain[$idx];
            }
            if (is_array($hourlyShowers) && isset($hourlyShowers[$idx])) {
                $rainMm += (float) $hourlyShowers[$idx];
            }
            if (is_array($hourlySnowfall) && isset($hourlySnowfall[$idx])) {
                $rainMm += (float) $hourlySnowfall[$idx];
            }

            $probability = is_array($hourlyProb) && isset($hourlyProb[$idx]) ? (int) $hourlyProb[$idx] : null;

            $rows[] = [
                'time_iso' => $timeIso,
                'time_label' => CarbonImmutable::parse($timeIso, $timezone)->format('H:i'),
                'temperature' => is_array($hourlyTemps) ? ($hourlyTemps[$idx] ?? null) : null,
                'rain_mm' => $rainMm,
                'probability' => $probability,
                'weather' => $rowVisual,
            ];
        }

        $currentTimeLabel = null;
        if (is_string($currentTimeIso) && $currentTimeIso !== '') {
            $currentTimeLabel = CarbonImmutable::parse($currentTimeIso, $timezone)->format('d M Y H:i');
        }

        return view('weather.index', [
            'locationName' => 'Desa Singasari',
            'timezone' => $timezone,
            'coordinates' => [
                'lat' => config('weather.open_meteo.latitude'),
                'lon' => config('weather.open_meteo.longitude'),
            ],
            'current' => [
                'time_label' => $currentTimeLabel,
                'temperature' => $temperature,
                'humidity' => $humidity,
                'windspeed_kmh' => $effectiveWindKmh,
                'weathercode' => $weatherCode,
            ],
            'visual' => $visual,
            'insights' => [
                'status_jemur' => $statusJemur,
                'status_pupuk' => $statusPupuk,
                'emergency_mode' => $emergencyMode,
            ],
            'forecastRows' => $rows,
        ]);
    }
}
