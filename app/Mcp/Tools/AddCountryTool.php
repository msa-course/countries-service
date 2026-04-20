<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Domain\Countries\Actions\CreateCountry;
use App\Domain\Countries\Enums\CountryStatus;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Adds a new country to the tracker.')]
class AddCountryTool extends Tool
{
    public function __construct(
        private CreateCountry $action
    ) {}

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'unique:countries,name'],
            'status' => ['nullable', Rule::enum(CountryStatus::class)],
            'rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'notes' => ['nullable', 'string'],
        ]);

        $country = $this->action->execute($validated);

        return Response::text("Added: {$country->name} ({$country->status->value})");
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()->description('Country name')->required(),
            'status' => $schema->string()->enum(['want_to_visit', 'visited', 'living']),
            'rating' => $schema->integer()->description('Rating from 1 to 10'),
            'notes' => $schema->string()->description('Personal notes'),
        ];
    }
}
