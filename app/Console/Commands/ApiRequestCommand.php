<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\GeneratorCommand;

#[Signature('make:api-request {name}')]
#[Description('create a new api request class')]
class ApiRequestCommand extends GeneratorCommand
{

    protected function getStub(): string
    {
        return __DIR__.'/stubs/api-request.stubs';
    }

    protected function getDefaultNamespace($rootNamespace): string
    {
        return $rootNamespace . '/Http/ApiRequests';
    }
}
