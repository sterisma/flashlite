<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Generators;

use InvalidArgumentException;
use Sterisma\Flashlite\Console\Generators\Generator;

final class InitGenerator extends Generator
{
    protected function stubName(): string
    {
        return 'index.stub';
    }

    protected function namespaceSegment(): string
    {
        return '';
    }

    protected function destinationSegment(): string
    {
        return '';
    }

    protected function destination(string $class): string
    {
        $root = $class;

        if (
            $root === ''
            || $root === '.'
            || $root === '..'
            || !preg_match('/^[A-Za-z0-9_-]+$/D', $root)
        ) {
            throw new InvalidArgumentException(
                "Invalid document root [{$root}]"
            );
        }

        return $this->project->basePath()
            . DIRECTORY_SEPARATOR
            . $root
            . DIRECTORY_SEPARATOR
            . 'index.php';
    }

    protected function compile(string $class): string
    {
        return str_replace(
            [
                '{{ root }}'
            ],
            [
                $this->project->rootDirectory()
            ],
            $this->stub()
        );
    }
}
