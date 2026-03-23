<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Countries\Actions\CreateCountry;
use App\Domain\Countries\Actions\GetWeather;
use App\Domain\Countries\Enums\CountryStatus;
use App\Domain\Countries\Models\Country;
use App\Http\Requests\StoreCountryRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CountriesController
{
    public function index(): JsonResponse
    {
        return response()->json(Country::all());
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(Country::query()->findOrFail($id));
    }

    public function store(StoreCountryRequest $request, CreateCountry $action): JsonResponse
    {
        $validated = $request->validated();

        return response()->json($action->execute($validated), status: 201);
    }

    public function update(int $id, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', 'string', Rule::enum(CountryStatus::class)],
            'rating' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:10'],
            'notes' => ['sometimes', 'nullable', 'string'],
        ]);

        $country = Country::query()->findOrFail($id);
        $country->update($validated);

        return response()->json($country);
    }

    public function destroy(int $id): JsonResponse
    {
        Country::destroy($id);

        return response()->json(null, 204);
    }

    public function weather(int $id, GetWeather $action): JsonResponse
    {
        return response()->json($action->execute($id));
    }
}
