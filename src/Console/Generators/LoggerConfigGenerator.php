<?php

namespace Sterisma\Flashlite\Console\Generators;

final class LoggerConfigGenerator
    extends AbstractConfigGenerator
{
    protected function fileName(): string
    {
        return 'logger';
    }

    protected function stubName(): string
    {
        return 'logger.stub';
    }
}