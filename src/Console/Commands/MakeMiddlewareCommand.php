<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Commands;

use Override;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Generators\MiddlewareGenerator;
use Sterisma\Flashlite\Console\Support\ComposerProject;

final class MakeMiddlewareCommand extends Command
{

    #[Override]
    public function signature(): string
    {
        return 'make:middleware';
    }

    #[Override]
    public function description(): string
    {
        return 'Create a Middleware';
    }

    #[Override]
    public function handle(array $arguments = []): int
    {
        $name = $arguments[0] ?? null;
        $postfixed = false;

        if (!$name) {
            $this->error(
                "Middleware name required."
            );


            $this->line(
                'Example: flash make:middleware AuthMiddleware'
            );

            $this->line(
                'Or simply like this: flash make:middleware Auth'
            );

            return 1;
        }

        // Huruf pertama Wajib Capital
        if (!preg_match('/^[A-Z][A-Za-z0-9_]*$/', $name)) {
            $this->error(
                'Invalid middleware name.'
            );

            $this->line(
                'Example: flash make:middleware AuthMiddleware'
            );

            $this->line(
                'Or simply like this: flash make:middleware Auth'
            );

            return 1;
        }

        if (str_contains(strtolower($name), 'middleware')){
            $postfixed = true;
        }

        if (!$postfixed) $name .= "Middleware";

        try {
            $project = new ComposerProject(getcwd());

            $generator = new MiddlewareGenerator($project);

            $path = $generator->generate($name);

            $this->success("Middleware created successfully.");

            $this->line("Path: {$path}");

            return 0;
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return 1;
        }
    }
}
