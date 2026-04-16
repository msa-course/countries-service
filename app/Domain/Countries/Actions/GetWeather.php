<?php

declare(strict_types=1);

namespace App\Domain\Countries\Actions;

use App\Domain\Apis\CountriesInfoService\CountriesInfoApi;
use App\Domain\Apis\WeatherService\WeatherApi;
use App\Domain\Countries\Data\WeatherData;
use App\Domain\Countries\Models\Country;
use Exception;

readonly class GetWeather
{
    public function __construct(
        private CountriesInfoApi $countriesInfoApi,
        private WeatherApi $weatherApi,
    ) {}

    /**
     * @throws Exception
     */
    public function execute(int $countryId): WeatherData
    {
        $country = Country::query()->findOrFail($countryId);

        $info = $this->countriesInfoApi->byName($country->name);

        if ($info->lat === null || $info->lon === null) {
            throw new Exception('Country not found');
        }

        $weather = $this->weatherApi->getWeather($info->lat, $info->lon);

        return new WeatherData(
            capital: $info->capital,
            temp: $weather->temp,
            condition: $weather->condition,
        );
    }
}
