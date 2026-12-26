<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Commands;

use Override;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Generators\DtoGenerator;
use Sterisma\Flashlite\Console\Support\ComposerProject;

final class MakeDtoCommand extends Command
{

    #[Override]
    public function signature(): string
    {
        return 'make:dto';
    }

    #[Override]
    public function description(): string
    {
        return 'Create a DTO';
    }

    #[Override]
    public function handle(array $arguments = []): int
    {
        $name = $arguments[0] ?? null;
        $postfixed = false;

        if (!$name) {
            $this->error(
                "DTO name required."
            );


            $this->line(
                'Example: flash make:dto UserDto'
            );

            $this->line(
                'Or simply like this: flash make:dto User'
            );

            return 1;
        }

        // Huruf pertama Wajib Capital
        if (!preg_match('/^[A-Z][A-Za-z0-9_]*$/', $name)) {
            $this->error(
                'Invalid DTO name.'
            );

            $this->line(
                'Example: flash make:dto UserDto'
            );

            $this->line(
                'Or simply like this: flash make:dto User'
            );

            return 1;
        }

        if (str_contains(strtolower($name), 'dto')){
            $postfixed = true;
        }

        if (!$postfixed) $name .= "Dto";

        try {
            $project = new ComposerProject(getcwd());

            $generator = new DtoGenerator($project);

            $path = $generator->generate($name);

            $this->success("DTO created successfully.");

            $this->line("Path: {$path}");

            return 0;
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return 1;
        }
    }
}
