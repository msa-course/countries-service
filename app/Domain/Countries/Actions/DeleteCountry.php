<?php

declare(strict_types=1);

namespace App\Domain\Countries\Actions;

use App\Domain\Countries\Models\Country;

class DeleteCountry
{
    public function execute(int $id): void
    {
        Country::destroy($id);
    }
}
