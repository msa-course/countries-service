<?php

declare(strict_types=1);

namespace App\Domain\Support\Apis;

use Exception;

class ApiException extends Exception
{
    public function __construct(string $message = '', int $code = 500)
    {
        parent::__construct($message, $code);
    }
}
