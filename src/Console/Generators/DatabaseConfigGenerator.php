<?php

namespace Sterisma\Flashlite\Console\Generators;

final class DatabaseConfigGenerator
    extends AbstractConfigGenerator
{
    protected function fileName(): string
    {
        return 'database';
    }

    protected function stubName(): string
    {
        return 'database.stub';
    }
}