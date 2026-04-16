<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Domain\Countries\Enums\CountryStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatchCountryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', 'string', Rule::enum(CountryStatus::class)],
            'rating' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:10'],
            'notes' => ['sometimes', 'nullable', 'string'],
        ];
    }
}
