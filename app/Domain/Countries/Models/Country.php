<?php

declare(strict_types=1);

namespace App\Domain\Countries\Models;

use App\Domain\Countries\Enums\CountryStatus;
use App\Domain\Countries\Models\Tests\Factories\CountryFactory;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property CountryStatus $status
 * @property ?int $rating
 * @property ?string $notes
 * @property ?CarbonInterface $created_at
 * @property ?CarbonInterface $updated_at
 */
class Country extends Model
{
    protected $fillable = [
        'name',
        'status',
        'rating',
        'notes',
    ];

    protected $casts = [
        'status' => CountryStatus::class,
    ];

    public static function factory(): CountryFactory
    {
        return CountryFactory::new();
    }
}
