<?php

declare(strict_types=1);

namespace App\Domain\Apis\CountriesInfoService\Responses;

use App\Support\Data\Casts\IndexedArrayCast;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

class CountryInfoResponse extends Data
{
    /**
     * @param array<int, string> $languages
     */
    public function __construct(
        #[MapInputName('capital.0')]
        public ?string $capital,
        #[MapInputName('capitalInfo.latlng.0')]
        public ?float $lat,
        #[MapInputName('capitalInfo.latlng.1')]
        public ?float $lon,
        public ?int $population,
        #[WithCast(IndexedArrayCast::class)]
        public array $languages,
    ) {}

}
