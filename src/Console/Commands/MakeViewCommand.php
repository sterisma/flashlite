<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Commands;

use Override;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Generators\ViewGenerator;
use Sterisma\Flashlite\Console\Support\ComposerProject;

final class MakeViewCommand extends Command
{

    #[Override]
    public function signature(): string
    {
        return 'make:view';
    }

    #[Override]
    public function description(): string
    {
        return 'Create a view. view must be like this: folder/viewfile';
    }

    #[Override]
    public function handle(array $arguments = []): int
    {
        $path = $arguments[0] ?? null;

        if (!$path) {
            $this->error(
                "View path required."
            );


            $this->line(
                'Example: flash make:route users/addNewUser'
            );

            $this->line(
                'remember to always use / like this: folder/viewfile'
            );

            return 1;
        }

        // path wajib ada slash
        if (!preg_match('/\//', $path)) {
            $this->error(
                "View path must contains / and follows folder/viewfile format."
            );

            $this->line(
                'Example: flash make:route users/addNewUser'
            );

            $this->line(
                'remember to always use / like this: folder/viewfile'
            );

            return 1;
        }

        try {
            $project = new ComposerProject(getcwd());

            $generator = new ViewGenerator($project);

            $path = $generator->generate($path);

            $this->success("View created successfully.");

            $this->line("Path: {$path}");

            return 0;
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return 1;
        }
    }
}
