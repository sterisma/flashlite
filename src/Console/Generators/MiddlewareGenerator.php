<?php

namespace Sterisma\Flashlite\Console\Generators;

final class MiddlewareGenerator
extends Generator
{
    protected function stubName(): string
    {
        return 'middleware.stub';
    }

    protected function namespaceSegment(): string
    {
        return 'Middlewares';
    }

    protected function destinationSegment(): string
    {
        return 'Middlewares';
    }
}
