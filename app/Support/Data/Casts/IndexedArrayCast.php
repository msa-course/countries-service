<?php

declare(strict_types=1);

namespace App\Support\Data\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Casts\Uncastable;
use Spatie\LaravelData\Contracts\BaseData;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;

/**
 * @template TData of BaseData
 */
class IndexedArrayCast implements Cast
{
    /**
     * @param CreationContext<TData> $context
     * @return array<int, mixed>|Uncastable
     */
    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): array|Uncastable
    {
        if (! is_array($value)) {
            return Uncastable::create();
        }

        return array_values($value);
    }
}
