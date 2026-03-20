<?php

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
            $config = config('services.rest_countries_service');

            return new CountriesInfoApi(baseUrl: $config->string('base_url'));
        });

        $this->app->bind(WeatherApi::class, function () {
            $config = config('services.weather_service');

            return new WeatherApi(baseUrl: $config->string('base_url'));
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
