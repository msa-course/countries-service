<?php

declare(strict_types=1);

namespace App\Mcp\Servers;

use App\Mcp\Tools\AddCountryTool;
use App\Mcp\Tools\ListCountriesTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Countries Server')]
#[Version('0.0.1')]
#[Instructions('This server provides list of countries user cares about')]
class CountriesServer extends Server
{
    protected array $tools = [
        ListCountriesTool::class,
        AddCountryTool::class,
    ];

    protected array $resources = [
        //
    ];

    protected array $prompts = [
        //
    ];
}
