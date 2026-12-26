<?php

namespace Sterisma\Flashlite\Console\Commands;

use Throwable;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Support\ComposerProject;
use Sterisma\Flashlite\Console\Generators\DatabaseConfigGenerator;

final class ConfigDatabaseCommand
    extends Command
{
    public function signature(): string
    {
        return 'config:database';
    }

    public function description(): string
    {
        return 'Generate database configuration. This config file is depended by Flashlite to communicate with database.';
    }

    public function handle(
        array $arguments = []
    ): int {

        try {

            $project = new ComposerProject(
                getcwd()
            );

            $generator =
                new DatabaseConfigGenerator(
                    $project
                );

            $path = $generator->generate();

            $this->success(
                'Database configuration created.'
            );

            $this->line(
                "Path: {$path}"
            );

            $this->line('');

            $this->warning(
                'Remember to register DatabaseServiceProvider.'
            );

            return 0;

        } catch (Throwable $exception) {

            $this->error(
                $exception->getMessage()
            );

            return 1;
        }
    }
}