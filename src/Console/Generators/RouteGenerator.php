<?php

namespace Sterisma\Flashlite\Console\Generators;

use RuntimeException;
use Sterisma\Flashlite\Console\Support\ComposerProject;

class RouteGenerator
{
    private string $stubName = 'route.stub';
    private string $destinationSegment = 'routes';

    public function __construct(
        protected readonly ComposerProject $project
    ) {}

    /**
     * Generate file.
     */
    public function generate(
        string $path
    ): string {

        $destination = $this->destination(
            $path
        );

        $directory = dirname(
            $destination
        );

        if (!is_dir($directory)) {

            mkdir(
                $directory,
                0777,
                true
            );
        }

        if (file_exists($destination)) {

            throw new RuntimeException(
                "File already exists [{$destination}]"
            );
        }

        file_put_contents(
            $destination,
            $this->compile($path)
        );

        return $destination;
    }

    /**
     * Lokasi file hasil generate.
     */
    protected function destination(
        string $path
    ): string {

        return $this->project->path(
            $this->destinationSegment
        )
            . DIRECTORY_SEPARATOR
            . $path
            . '.php';
    }

    /**
     * Compile stub.
     */
    protected function compile(
        string $path
    ): string {

        return str_replace(
            [
                '{{ path }}'
            ],
            [
                "/" . strtolower($path)
            ],
            $this->stub()
        );
    }

    /**
     * Ambil isi stub.
     */
    protected function stub(): string
    {
        $path = dirname(__DIR__)
            . DIRECTORY_SEPARATOR
            . 'Stubs'
            . DIRECTORY_SEPARATOR
            . $this->stubName;

        if (!file_exists($path)) {

            throw new RuntimeException(
                "Stub not found [{$path}]"
            );
        }

        return file_get_contents($path);
    }
}
