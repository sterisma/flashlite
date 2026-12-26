<?php

namespace Sterisma\Flashlite\Console\Generators;

final class UserConfigGenerator
    extends Generator
{
    protected function stubName(): string
    {
        return 'user_config.stub';
    }

    protected function namespaceSegment(): string
    {
        return '';
    }

    protected function destinationSegment(): string
    {
        return '../config';
    }

    protected function destination(
        string $class
    ): string {

        return $this->project->basePath()
            . DIRECTORY_SEPARATOR
            . 'config'
            . DIRECTORY_SEPARATOR
            . strtolower($class)
            . '.php';
    }

    protected function compile(
        string $class
    ): string {

        return $this->stub();
    }
}