<?php

namespace Sterisma\Flashlite\Console\Generators;

use RuntimeException;
use Sterisma\Flashlite\Console\Support\ComposerProject;

abstract class Generator
{
    public function __construct(
        protected readonly ComposerProject $project
    ) {}

    /**
     * Nama stub.
     */
    abstract protected function stubName(): string;

    /**
     * Namespace tujuan.
     *
     * Contoh: Controllers
     */
    abstract protected function namespaceSegment(): string;

    /**
     * Folder tujuan.
     *
     * Contoh: Controllers
     */
    abstract protected function destinationSegment(): string;

    /**
     * Generate file.
     */
    public function generate(
        string $class
    ): string {

        $destination = $this->destination(
            $class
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
            $this->compile($class)
        );

        return $destination;
    }

    /**
     * Lokasi file hasil generate.
     */
    protected function destination(
        string $class
    ): string {

        return $this->project->path(
            $this->destinationSegment()
        )
            . DIRECTORY_SEPARATOR
            . $class
            . '.php';
    }

    /**
     * Compile stub.
     */
    protected function compile(
        string $class
    ): string {

        return str_replace(
            [
                '{{ namespace }}',
                '{{ class }}'
            ],
            [
                $this->project->namespace(
                    $this->namespaceSegment()
                ),
                $class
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
            . $this->stubName();

        if (!file_exists($path)) {

            throw new RuntimeException(
                "Stub not found [{$path}]"
            );
        }

        return file_get_contents($path);
    }
}
