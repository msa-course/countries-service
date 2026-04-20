<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Domain\Countries\Enums\CountryStatus;
use App\Domain\Countries\Models\Country;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Returns a list of tracked countries. Optionally filter by status: want_to_visit, visited, living')]
class ListCountriesTool extends Tool
{
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::enum(CountryStatus::class)],
        ]);

        $countries = Country::query();

        if (isset($validated['status'])) {
            $countries->where('status', $validated['status']);
        }

        return Response::text($countries->get()->toJson());
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'status' => $schema->string()->enum(CountryStatus::class)->description('Filter by visit status'),
        ];
    }
}
