<?php

namespace Sterisma\Flashlite\Console\Generators;

final class DtoGenerator
extends Generator
{
    protected function stubName(): string
    {
        return 'dto.stub';
    }

    protected function namespaceSegment(): string
    {
        return 'Dtos';
    }

    protected function destinationSegment(): string
    {
        return 'Dtos';
    }
}
