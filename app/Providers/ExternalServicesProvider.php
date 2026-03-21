<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Apis\CountriesInfoService\CountriesInfoApi;
use App\Domain\Apis\WeatherService\WeatherApi;
use Illuminate\Support\ServiceProvider;

class ExternalServicesProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(CountriesInfoApi::class, function () {
            $baseUrl = config()->string('services.rest_countries_service.base_url');

            return new CountriesInfoApi($baseUrl);
        });

        $this->app->bind(WeatherApi::class, function () {
            $baseUrl = config()->string('services.weather_service.base_url');

            return new WeatherApi($baseUrl);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
