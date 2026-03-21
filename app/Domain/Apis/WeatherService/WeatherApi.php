<?php

declare(strict_types=1);

namespace App\Domain\Apis\WeatherService;

use App\Domain\Apis\WeatherService\Responses\WeatherResponse;
use App\Domain\Support\Apis\ApiException;
use App\Domain\Support\Apis\BaseApi;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class WeatherApi extends BaseApi
{
    public function __construct(private readonly string $baseUrl) {}

    /**
     * @throws ApiException
     */
    public function getWeather(float $lat, float $lon): WeatherResponse
    {
        return $this->performRequest(
            request: fn () => Http::baseUrl($this->baseUrl)
                ->acceptJson()
                ->timeout(5)
                ->throw()
                ->get('/api/weather', ['lat' => $lat, 'lon' => $lon]),

            then: fn (Response $response) => WeatherResponse::from($response->json())
        );
    }
}
