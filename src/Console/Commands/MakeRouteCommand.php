<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Commands;

use Override;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Generators\RouteGenerator;
use Sterisma\Flashlite\Console\Support\ComposerProject;

final class MakeRouteCommand extends Command
{

    #[Override]
    public function signature(): string
    {
        return 'make:route';
    }

    #[Override]
    public function description(): string
    {
        return 'Create a Group of routes';
    }

    #[Override]
    public function handle(array $arguments = []): int
    {
        $name = $arguments[0] ?? null;

        if (!$name) {
            $this->error(
                "Route group name required."
            );


            $this->line(
                'Example: flash make:route users'
            );

            return 1;
        }

        try {
            $project = new ComposerProject(getcwd());

            $generator = new RouteGenerator($project);

            $path = $generator->generate($name);

            $this->success("Route group created successfully.");

            $this->line("Path: {$path}");

            return 0;
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return 1;
        }
    }
}
