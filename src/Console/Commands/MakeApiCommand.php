<?php

namespace Sterisma\Flashlite\Console\Commands;

use Throwable;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Support\ComposerProject;
use Sterisma\Flashlite\Console\Generators\ApiGenerator;
use Sterisma\Flashlite\Console\Generators\DtoGenerator;
use Sterisma\Flashlite\Console\Generators\RepositoryGenerator;
use Sterisma\Flashlite\Console\Generators\ControllerGenerator;
use Sterisma\Flashlite\Console\Generators\ApiRouteGenerator;

final class MakeApiCommand
    extends Command
{
    public function signature(): string
    {
        return 'make:api';
    }

    public function description(): string
    {
        return 'Generate API scaffold';
    }

    public function handle(
        array $arguments = []
    ): int {

        $resource = $arguments[0] ?? null;

        if (!$resource) {

            $this->error(
                'Resource name is required.'
            );

            return 1;
        }

        // Huruf pertama Wajib Capital
        if (!preg_match('/^[A-Z][A-Za-z0-9_]*$/', $resource)) {
            $this->error(
                'Invalid controller name.'
            );

            $this->line(
                'First character of Resource must be capitalized'
            );

            $this->line(
                'Example: flash make:api Users'
            );

            return 1;
        }

        try {

            $project = new ComposerProject(
                getcwd()
            );

            $generator = new ApiGenerator(
                new ControllerGenerator($project),
                new RepositoryGenerator($project),
                new DtoGenerator($project),
                new ApiRouteGenerator($project)
            );

            $files = $generator->generate(
                $resource
            );

            $this->success(
                'API scaffold generated.'
            );

            foreach ($files as $type => $path) {

                $this->line(
                    sprintf(
                        '%-15s %s',
                        ucfirst($type),
                        $path
                    )
                );
            }

            return 0;

        } catch (Throwable $exception) {

            $this->error(
                $exception->getMessage()
            );

            return 1;
        }
    }
}