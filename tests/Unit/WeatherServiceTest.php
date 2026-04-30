<?php

namespace Tests\Unit;

use App\Services\WeatherService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class WeatherServiceTest extends TestCase
{
    #[Test]
    public function it_finds_hourly_index_by_flooring_current_time_to_current_hour(): void
    {
        $service = new WeatherService();

        $forecast = [
            'timezone' => 'Asia/Jakarta',
            'current' => [
                'time' => '2026-04-30T17:15',
            ],
            'hourly' => [
                'time' => [
                    '2026-04-30T17:00',
                    '2026-04-30T18:00',
                    '2026-04-30T19:00',
                ],
            ],
        ];

        $this->assertSame(0, $service->findHourlyIndex($forecast));
    }

    #[Test]
    public function it_finds_forecast_start_index_by_ceiling_current_time_to_next_hour(): void
    {
        $service = new WeatherService();

        $forecast = [
            'timezone' => 'Asia/Jakarta',
            'current' => [
                'time' => '2026-04-30T17:15',
            ],
            'hourly' => [
                'time' => [
                    '2026-04-30T17:00',
                    '2026-04-30T18:00',
                    '2026-04-30T19:00',
                ],
            ],
        ];

        $this->assertSame(1, $service->findHourlyForecastStartIndex($forecast));
    }

    #[Test]
    public function it_prefers_exact_match_when_available(): void
    {
        $service = new WeatherService();

        $forecast = [
            'timezone' => 'Asia/Jakarta',
            'current' => [
                'time' => '2026-04-30T18:00',
            ],
            'hourly' => [
                'time' => [
                    '2026-04-30T17:00',
                    '2026-04-30T18:00',
                    '2026-04-30T19:00',
                ],
            ],
        ];

        $this->assertSame(1, $service->findHourlyIndex($forecast));
    }

    #[Test]
    public function it_supports_legacy_current_weather_time_field(): void
    {
        $service = new WeatherService();

        $forecast = [
            'timezone' => 'Asia/Jakarta',
            'current_weather' => [
                'time' => '2026-04-30T17:15',
            ],
            'hourly' => [
                'time' => [
                    '2026-04-30T17:00',
                    '2026-04-30T18:00',
                    '2026-04-30T19:00',
                ],
            ],
        ];

        $this->assertSame(0, $service->findHourlyIndex($forecast));
        $this->assertSame(1, $service->findHourlyForecastStartIndex($forecast));
    }
}
