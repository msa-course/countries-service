<?php

declare(strict_types=1);

use App\Mcp\Servers\CountriesServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::local('countries', CountriesServer::class);
