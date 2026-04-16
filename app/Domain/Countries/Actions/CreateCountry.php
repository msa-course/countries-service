<?php

declare(strict_types=1);

namespace App\Domain\Countries\Actions;

use App\Domain\Countries\Models\Country;

class CreateCountry
{
    /**
     * @param array<string, mixed> $fields
     */
    public function execute(array $fields): Country
    {
        return Country::create($fields);
    }
}
