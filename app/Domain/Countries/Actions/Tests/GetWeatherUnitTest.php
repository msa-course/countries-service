<?php

declare(strict_types=1);

use App\Domain\Apis\CountriesInfoService\CountriesInfoApi;
use App\Domain\Apis\CountriesInfoService\Responses\CountryInfoResponse;
use App\Domain\Apis\WeatherService\Responses\WeatherResponse;
use App\Domain\Apis\WeatherService\WeatherApi;
use App\Domain\Countries\Actions\GetWeather;
use App\Domain\Countries\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('returns weather data', function () {
    $country = Country::factory()->create();

    $this->mock(CountriesInfoApi::class)
        ->shouldReceive('byName')
        ->once()
        ->andReturn(CountryInfoResponse::from([
            'capitalInfo' => [
                'latlng' => [1, 1],
            ],
            'languages' => [],
        ]));

    $this->mock(WeatherApi::class)
        ->shouldReceive('getWeather')
        ->once()
        ->andReturn(WeatherResponse::from([
            'temp' => 18,
            'condition' => 'Cloudy',
        ]));

    $action = resolve(GetWeather::class);

    $weather = $action->execute($country->id);

    expect($weather->temp)->toBe(18.0)
        ->and($weather->condition)->toBe('Cloudy');
});
