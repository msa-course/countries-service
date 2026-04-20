<?php

declare(strict_types=1);

namespace App\Domain\Countries\Models\Tests\Factories;

use App\Domain\Countries\Enums\CountryStatus;
use App\Domain\Countries\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Country>
 */
class CountryFactory extends Factory
{
    protected $model = Country::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->country(),
            'status' => $this->faker->randomElement(CountryStatus::cases())->value,
            'rating' => $this->faker->optional()->numberBetween(1, 10),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
