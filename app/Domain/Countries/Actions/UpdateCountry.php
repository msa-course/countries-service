<?php

declare(strict_types=1);

namespace App\Domain\Countries\Actions;

use App\Domain\Countries\Models\Country;

class UpdateCountry
{
    /**
     * @param array<string, mixed> $fields
     */
    public function execute(int $id, array $fields): Country
    {
        $country = Country::query()->findOrFail($id);
        $country->update($fields);

        return $country;
    }
}
