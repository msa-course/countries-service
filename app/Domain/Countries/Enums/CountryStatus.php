<?php

declare(strict_types=1);

namespace App\Domain\Countries\Enums;

enum CountryStatus: string
{
    case WantToVisit = 'want_to_visit';
    case Visited = 'visited';
    case Living = 'living';
}
