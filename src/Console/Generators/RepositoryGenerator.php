<?php

namespace Sterisma\Flashlite\Console\Generators;

final class RepositoryGenerator
    extends Generator
{
    protected function stubName(): string
    {
        return 'repository.stub';
    }

    protected function namespaceSegment(): string
    {
        return 'Repositories';
    }

    protected function destinationSegment(): string
    {
        return 'Repositories';
    }
}