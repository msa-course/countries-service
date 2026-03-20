<?php

declare(strict_types=1);

namespace App\Domain\Apis\WeatherService\Responses;

use Spatie\LaravelData\Data;

class WeatherResponse extends Data
{
    public function __construct(
        public ?float $temp,
        public ?string $condition,
        public ?float $humidity,
        public ?float $wind_speed,
        public ?string $wind_dir,
        public ?float $pressure_mm,
    ) {}
}
