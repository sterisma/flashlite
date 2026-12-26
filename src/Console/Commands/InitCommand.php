<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Commands;

use Override;
use Throwable;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Generators\EnvGenerator;
use Sterisma\Flashlite\Console\Generators\InitGenerator;
use Sterisma\Flashlite\Console\Support\ComposerProject;

final class InitCommand extends Command
{
    #[Override]
    public function signature(): string
    {
        return 'init';
    }

    #[Override]
    public function description(): string
    {
        return 'Initialize a Flashlite application';
    }

    #[Override]
    public function handle(array $arguments = []): int
    {
        if (count($arguments) > 1) {
            $this->error('Too many arguments.');

            $this->line(
                'Usage: flash init [root]'
            );

            return 1;
        }

        $root = $arguments[0] ?? 'public';

        // "." berarti gunakan document root default.
        if ($root === '.') {
            $root = 'public';
        }

        try {
            $project = new ComposerProject(getcwd());

            $generator = new InitGenerator($project);

            $dotenvgen = new EnvGenerator($project);

            $path = $generator->generate($root);

            $dotenv = $dotenvgen->generate('.env');

            $this->success(
                'Flashlite application initialized successfully.'
            );

            $this->line("Document Root: {$root}");
            $this->line("Entry Point  : {$path}");
            $this->line("Environment  : {$dotenv}");

            $this->line('');

            $this->line('Start development server:');

            if ($root === 'public') {
                $this->line(
                    'php ./bin/flash serve'
                );
            } else {
                $this->line(
                    "php ./bin/flash serve --root={$root}"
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