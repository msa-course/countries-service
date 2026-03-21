<?php

declare(strict_types=1);

namespace App\Domain\Apis\CountriesInfoService;

use App\Domain\Apis\CountriesInfoService\Responses\CountryInfoResponse;
use App\Domain\Support\Apis\ApiException;
use App\Domain\Support\Apis\BaseApi;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class CountriesInfoApi extends BaseApi
{
    public function __construct(private readonly string $baseUrl) {}

    /**
     * @throws ApiException
     */
    public function byName(string $name): CountryInfoResponse
    {
        return $this->performRequest(
            request: fn () => Http::baseUrl($this->baseUrl)
                ->acceptJson()
                ->timeout(5)
                ->throw()
                ->get('/name/'.urlencode($name), ['fields' => 'name,capital,latlng,population,languages,capitalInfo']),

            then: fn (Response $response) => CountryInfoResponse::from($response->json()[0])
        );
    }
}
