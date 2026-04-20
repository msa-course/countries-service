<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Countries\Actions\CreateCountry;
use App\Domain\Countries\Actions\DeleteCountry;
use App\Domain\Countries\Actions\GetWeather;
use App\Domain\Countries\Actions\UpdateCountry;
use App\Domain\Countries\Enums\CountryStatus;
use App\Domain\Countries\Models\Country;
use App\Http\Requests\PatchCountryRequest;
use App\Http\Requests\StoreCountryRequest;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CountriesController
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::enum(CountryStatus::class)],
        ]);

        $countries = Country::query();

        if (isset($validated['status'])) {
            $countries->where('status', $validated['status']);
        }

        return response()->json($countries->get());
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

    public function update(int $id, PatchCountryRequest $request, UpdateCountry $action): JsonResponse
    {
        $validated = $request->validated();

        return response()->json($action->execute($id, $validated));
    }

    public function destroy(int $id, DeleteCountry $action): JsonResponse
    {
        $action->execute($id);

        return response()->json(null, 204);
    }

    /**
     * @throws Exception
     */
    public function weather(int $id, GetWeather $action): JsonResponse
    {
        return response()->json($action->execute($id));
    }
}
