<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Commands;

use Override;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Generators\ControllerGenerator;
use Sterisma\Flashlite\Console\Support\ComposerProject;

final class MakeControllerCommand extends Command
{

    #[Override]
    public function signature(): string
    {
        return 'make:controller';
    }

    #[Override]
    public function description(): string
    {
        return 'Create a controller';
    }

    #[Override]
    public function handle(array $arguments = []): int
    {
        $name = $arguments[0] ?? null;
        $postfixed = false;

        if (!$name) {
            $this->error(
                "Controller name required."
            );


            $this->line(
                'Example: flash make:controller FooController'
            );

            $this->line(
                'Or simply like this: flash make:controller Foo'
            );

            return 1;
        }

        // Huruf pertama Wajib Capital
        if (!preg_match('/^[A-Z][A-Za-z0-9_]*$/', $name)) {
            $this->error(
                'Invalid controller name.'
            );

            $this->line(
                'Example: flash make:controller FooController'
            );

            $this->line(
                'Or simply like this: flash make:controller Foo'
            );

            return 1;
        }

        if (str_contains(strtolower($name), 'controller')){
            $postfixed = true;
        }

        if (!$postfixed) $name .= "Controller";

        try {
            $project = new ComposerProject(getcwd());

            $generator = new ControllerGenerator($project);

            $path = $generator->generate($name);

            $this->success("Controller created successfully.");

            $this->line("Path: {$path}");

            return 0;
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return 1;
        }
    }
}
