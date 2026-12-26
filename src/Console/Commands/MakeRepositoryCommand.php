<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Commands;

use Override;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Generators\RepositoryGenerator;
use Sterisma\Flashlite\Console\Support\ComposerProject;

final class MakeRepositoryCommand extends Command
{

    #[Override]
    public function signature(): string
    {
        return 'make:repo';
    }

    #[Override]
    public function description(): string
    {
        return 'Create a repository';
    }

    #[Override]
    public function handle(array $arguments = []): int
    {
        $name = $arguments[0] ?? null;
        $postfixed = false;

        if (!$name) {
            $this->error(
                "Repository name required."
            );


            $this->line(
                'Example: flash make:repo UserRepository'
            );

            $this->line(
                'Or simply like this: flash make:repo User'
            );

            return 1;
        }

        // Huruf pertama Wajib Capital
        if (!preg_match('/^[A-Z][A-Za-z0-9_]*$/', $name)) {
            $this->error(
                'Invalid repository name.'
            );

            $this->line(
                'Example: flash make:repo UserRepository'
            );

            $this->line(
                'Or simply like this: flash make:repo User'
            );

            return 1;
        }

        if (str_contains(strtolower($name), 'repo') || str_contains(strtolower($name), 'repository')) {
            $postfixed = true;

            $withoutPostfix = str_replace(['repo', 'repository'], '', strtolower($name));

            $name = ucfirst($withoutPostfix) . "Repository";
        }

        if (!$postfixed) $name .= "Repository";

        try {
            $project = new ComposerProject(getcwd());

            $generator = new RepositoryGenerator($project);

            $path = $generator->generate($name);

            $this->success("Repository created successfully.");

            $this->line("Path: {$path}");

            return 0;
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return 1;
        }
    }
}
