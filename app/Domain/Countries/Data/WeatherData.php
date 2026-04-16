<?php

declare(strict_types=1);

namespace App\Domain\Countries\Data;

class WeatherData
{
    public function __construct(
        public ?string $capital,
        public ?float $temp,
        public ?string $condition,
        public ?float $humidity = null,
        public ?float $wind_speed = null,
        public ?string $wind_dir = null,
        public ?float $pressure_mm = null,
    ) {}
}
