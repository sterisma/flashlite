<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Generators;

use Override;

final class EnvGenerator extends Generator
{

    protected function stubName(): string
    {
        return 'dotenv.stub';
    }


    protected function namespaceSegment(): string
    {
        return '';
    }


    protected function destinationSegment(): string
    {
        return '';
    }

    protected function destination(string $class = '.env'): string
    {
        return $this->project->basePath()
            . DIRECTORY_SEPARATOR
            . $class;
    }

    protected function compile(string $class): string
    {
        return $this->stub();
    }
}
