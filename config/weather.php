<?php

return [
    'open_meteo' => [
        'base_url' => env('OPEN_METEO_BASE_URL', 'https://api.open-meteo.com/v1/forecast'),
        'latitude' => env('WEATHER_LAT'),
        'longitude' => env('WEATHER_LON'),
        'timezone' => env('WEATHER_TIMEZONE', 'Asia/Jakarta'),

        // Cache hasil JSON API (menit)
        'cache_ttl_minutes' => (int) env('WEATHER_CACHE_TTL_MINUTES', 18),

        // Open-Meteo "current" fields (format baru).
        'current' => [
            'temperature_2m',
            'relative_humidity_2m',
            'rain',
            'weather_code',
            'wind_speed_10m',
        ],

        // Open-Meteo "hourly" fields.
        // Minimal sesuai requirement + beberapa field tambahan untuk UI & notifikasi.
        'hourly' => [
            // requirement
            'temperature_2m',
            'rain',
            'showers',
            'snowfall',
            'weather_code',

            // untuk UI / insights
            'relative_humidity_2m',
            'wind_speed_10m',

            // untuk notifikasi "prediksi hujan > 80%" (Open-Meteo memberi 0-100)
            'precipitation_probability',
        ],

        // Open-Meteo "daily" fields (sesuai URL contoh; boleh dipakai nanti).
        'daily' => [
            'weather_code',
            'apparent_temperature_min',
            'apparent_temperature_max',
            'sunrise',
            'sunset',
        ],

        'past_days' => 0,
        'forecast_days' => 7,
    ],
];
