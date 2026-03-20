<?php

declare(strict_types=1);

namespace App\Domain\Support\Apis;

use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;

class BaseApi
{
    /**
     * @template T
     *
     * @param Closure(): Response $request
     * @param ?Closure(Response): T $then
     * @return ($then is null ? Response : T)
     *
     * @throws ApiException
     */
    protected function performRequest(Closure $request, ?Closure $then = null): mixed
    {
        try {
            $response = $request();
        } catch (ConnectionException|RequestException $e) {
            throw new ApiException($e->getMessage(), $e->getCode());
        }

        if ($then === null) {
            return $response;
        }

        return $then($response);
    }
}
