<?php

declare(strict_types=1);

use App\Domain\Countries\Actions\GetWeather;
use App\Domain\Countries\Data\WeatherData;
use App\Domain\Countries\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(TestCase::class, RefreshDatabase::class);

test('creates country and returns 201', function () {
    $request = [
        'name' => 'France',
        'status' => 'visited',
        'rating' => 10,
    ];

    $this->postJson('/api/countries', $request)
        ->assertStatus(201)
        ->assertJsonPath('name', 'France')
        ->assertJsonPath('status', 'visited')
        ->assertJsonPath('rating', 10);

    assertDatabaseHas(Country::class, $request);
});

test('returns 422 when status is invalid', function () {
    $request = [
        'name' => 'France',
        'status' => 'invalid',
    ];

    $this->postJson('/api/countries', $request)
        ->assertStatus(422);
});

test('returns weather', function () {
    $country = Country::factory()->create();

    $this->mock(GetWeather::class)
        ->shouldReceive('execute')
        ->with($country->id)
        ->once()
        ->andReturn(new WeatherData(
            capital: 'Paris',
            temp: 18,
            condition: 'Cloudy'
        ));

    $this->getJson("/api/countries/$country->id/weather")
        ->assertStatus(200)
        ->assertJsonPath('temp', 18)
        ->assertJsonPath('condition', 'Cloudy');
});

test('can filter by status', function () {
    Country::factory()->create(['status' => 'visited']);
    Country::factory()->create(['status' => 'visited']);
    Country::factory()->create(['status' => 'want_to_visit']);

    $this->getJson('/api/countries?status=visited')
        ->assertStatus(200)
        ->assertJsonCount(2);
});

test('rejects invalid status filter', function () {
    $this->getJson('/api/countries?status=sssssssss')
        ->assertStatus(422);
});
