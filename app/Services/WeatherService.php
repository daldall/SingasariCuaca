<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WeatherService
{
    /**
     * Ambil data forecast Open-Meteo, dengan cache untuk menghindari request berulang.
     */
    public function getForecast(): array
    {
        $baseUrl = (string) config('weather.open_meteo.base_url');
        $latitude = config('weather.open_meteo.latitude');
        $longitude = config('weather.open_meteo.longitude');
        $timezone = (string) config('weather.open_meteo.timezone', 'Asia/Jakarta');
        $current = (array) config('weather.open_meteo.current', []);
        $hourly = (array) config('weather.open_meteo.hourly', []);
        $daily = (array) config('weather.open_meteo.daily', []);
        $pastDays = (int) config('weather.open_meteo.past_days', 0);
        $forecastDays = (int) config('weather.open_meteo.forecast_days', 7);

        $useLegacyCurrentWeather = count($current) === 0;
        $currentWeather = $useLegacyCurrentWeather
            ? (bool) config('weather.open_meteo.current_weather', true)
            : false;

        if ($latitude === null || $latitude === '' || $longitude === null || $longitude === '') {
            throw new \RuntimeException('WEATHER_LAT dan WEATHER_LON wajib diisi di .env');
        }

        $ttlConfigured = (int) config('weather.open_meteo.cache_ttl_minutes', 0);
        $ttlMinutes = $ttlConfigured > 0 ? $ttlConfigured : random_int(15, 20);
        $ttlMinutes = max(15, min(20, $ttlMinutes));

        $cacheKey = $this->cacheKey($latitude, $longitude, $timezone, $current, $hourly, $daily, $pastDays, $forecastDays, $currentWeather);

        return Cache::remember($cacheKey, now()->addMinutes($ttlMinutes), function () use ($baseUrl, $latitude, $longitude, $timezone, $current, $hourly, $daily, $pastDays, $forecastDays, $useLegacyCurrentWeather, $currentWeather) {
            $query = [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'hourly' => implode(',', $hourly),
                'timezone' => $timezone,
                'past_days' => $pastDays,
                'forecast_days' => $forecastDays,

                // Pastikan satuan sesuai kebutuhan rule (km/jam)
                'windspeed_unit' => 'kmh',
            ];

            if ($useLegacyCurrentWeather) {
                $query['current_weather'] = $currentWeather ? 'true' : 'false';
            } else {
                $query['current'] = implode(',', $current);
            }

            if (count($daily) > 0) {
                $query['daily'] = implode(',', $daily);
            }

            return Http::timeout(10)
                ->retry(2, 250)
                ->acceptJson()
                ->get($baseUrl, $query)
                ->throw()
                ->json();
        });
    }

    /**
     * Mapping WMO weathercode → status visual yang sederhana.
     *
     * Requirement status: Cerah, Berawan, Hujan Ringan, Hujan Lebat.
     */
    public function visualFromWeatherCode(?int $code): array
    {
        $code = $code ?? 0;

        // Default
        $label = 'Cerah';
        $icon = 'bi-sun';
        $jumbotronClass = 'bg-primary';
        $video = 'clear.mp4';

        // Cerah (0)
        if ($code === 0) {
            return compact('code', 'label', 'icon', 'jumbotronClass', 'video');
        }

        // Berawan (1-3), kabut (45/48)
        if (($code >= 1 && $code <= 3) || in_array($code, [45, 48], true)) {
            $label = 'Berawan';
            $icon = 'bi-clouds';
            $jumbotronClass = 'bg-secondary';
            $video = 'cloudy.mp4';

            return compact('code', 'label', 'icon', 'jumbotronClass', 'video');
        }

        // Hujan ringan
        if (in_array($code, [51, 53, 56, 57, 61, 63, 66, 80, 81], true)) {
            $label = 'Hujan Ringan';
            $icon = 'bi-cloud-drizzle';
            $jumbotronClass = 'bg-danger';
            $video = 'rain.mp4';

            return compact('code', 'label', 'icon', 'jumbotronClass', 'video');
        }

        // Hujan lebat / badai (>= 60 yang berat, hujan deras, petir)
        if (in_array($code, [55, 65, 67, 82, 95, 96, 99], true) || $code > 60) {
            $label = 'Hujan Lebat';
            $icon = 'bi-cloud-lightning-rain';
            $jumbotronClass = 'bg-danger';
            $video = in_array($code, [95, 96, 99], true) ? 'thunder.mp4' : 'rain-heavy.mp4';

            return compact('code', 'label', 'icon', 'jumbotronClass', 'video');
        }

        // Fallback selain kategori di atas
        $label = 'Berawan';
        $icon = 'bi-cloud';
        $jumbotronClass = 'bg-secondary';
        $video = 'cloudy.mp4';

        return compact('code', 'label', 'icon', 'jumbotronClass', 'video');
    }

    /**
     * Cari index waktu (hourly) terdekat dengan current.time.
     */
    public function findHourlyIndex(array $forecast): ?int
    {
        $hourlyTimes = Arr::get($forecast, 'hourly.time', []);
        $currentTime = Arr::get($forecast, 'current.time') ?? Arr::get($forecast, 'current_weather.time');

        if (!is_array($hourlyTimes) || $currentTime === null) {
            return null;
        }

        $index = array_search($currentTime, $hourlyTimes, true);
        if ($index !== false) {
            return (int) $index;
        }

        return null;
    }

    private function cacheKey(
        mixed $lat,
        mixed $lon,
        string $timezone,
        array $current,
        array $hourly,
        array $daily,
        int $pastDays,
        int $forecastDays,
        bool $currentWeather
    ): string
    {
        $payload = [
            'lat' => $lat,
            'lon' => $lon,
            'tz' => $timezone,
            'current' => $current,
            'hourly' => $hourly,
            'daily' => $daily,
            'past_days' => $pastDays,
            'forecast_days' => $forecastDays,
            'current_weather' => $currentWeather,
        ];

        return 'openmeteo:forecast:' . Str::of(json_encode($payload))->squish()->lower()->hash('sha256');
    }
}
