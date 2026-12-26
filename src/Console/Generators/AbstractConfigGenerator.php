<?php

namespace Sterisma\Flashlite\Console\Generators;

use RuntimeException;
use Sterisma\Flashlite\Console\Support\ComposerProject;

/**
 * Base generator untuk file konfigurasi.
 */
abstract class AbstractConfigGenerator
{
    public function __construct(
        protected readonly ComposerProject $project
    ) {}

    /**
     * Nama file config.
     *
     * Contoh: database
     */
    abstract protected function fileName(): string;

    /**
     * Nama stub.
     *
     * Contoh: database.stub
     */
    abstract protected function stubName(): string;

    /**
     * Generate config file.
     */
    public function generate(): string
    {
        $path = $this->project->basePath()
            . DIRECTORY_SEPARATOR
            . 'config'
            . DIRECTORY_SEPARATOR
            . $this->fileName()
            . '.php';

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
                sprintf(
                    'Configuration [%s] already exists.',
                    $this->fileName()
                )
            );
        }

        file_put_contents(
            $path,
            $this->stub()
        );

        return $path;
    }

    /**
     * Membaca stub.
     */
    protected function stub(): string
    {
        $path = dirname(__DIR__)
            . DIRECTORY_SEPARATOR
            . 'Stubs'
            . DIRECTORY_SEPARATOR
            . 'configs'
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
