<?php

namespace Sterisma\Flashlite\Console\Commands;

use Throwable;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Generators\UserConfigGenerator;
use Sterisma\Flashlite\Console\Support\ComposerProject;

final class MakeUserConfigCommand
    extends Command
{
    public function signature(): string
    {
        return 'make:config';
    }

    public function description(): string
    {
        return "Create a user's defined configuration file. This config file is not depended by Flashlite.";
    }

    public function handle(
        array $arguments = []
    ): int {

        $name = $arguments[0] ?? null;

        if (!$name) {

            $this->error(
                'Configuration name is required.'
            );

            $this->line(
                'Example: flash make:config caching'
            );

            return 1;
        }

        try {

            $project = new ComposerProject(
                getcwd()
            );

            $generator =
                new UserConfigGenerator(
                    $project
                );

            $path =
                $generator->generate(
                    $name
                );

            $this->success(
                'Configuration created successfully.'
            );

            $this->line(
                "Path: {$path}"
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