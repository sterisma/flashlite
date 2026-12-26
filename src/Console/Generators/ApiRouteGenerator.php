<?php

namespace Sterisma\Flashlite\Console\Generators;

use RuntimeException;
use Sterisma\Flashlite\Console\Support\ComposerProject;

final class ApiRouteGenerator
{
    public function __construct(
        private readonly ComposerProject $project
    ) {}

    public function generate(
        string $resource
    ): string {

        $filename = sprintf(
            'api.%s.php',
            strtolower($resource)
        );

        $path = $this->project->path(
            'routes'
        )
            . DIRECTORY_SEPARATOR
            . $filename;

        $directory = dirname($path);

        if (!is_dir($directory)) {
            mkdir(
                $directory,
                0777,
                true
            );
        }

        if (file_exists($path)) {

            throw new RuntimeException(
                "Route file already exists [{$path}]"
            );
        }

        file_put_contents(
            $path,
            $this->compile($resource)
        );

        return $path;
    }

    private function compile(
        string $resource
    ): string {

        $stub = file_get_contents(
            dirname(__DIR__)
                . '/Stubs/api_route.stub'
        );

        return str_replace(
            [
                '{{ controller_namespace }}',
                '{{ resource }}',
                '{{ controller_class }}'
            ],
            [
                $this->project->namespace('Controllers'),
                strtolower($resource),
                $resource . 'Controller',
            ],
            $stub
        );
    }
}
