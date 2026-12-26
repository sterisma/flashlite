<?php

declare(strict_types=1);

namespace Sterisma\Flashlite\Console\Support;

use RuntimeException;

final class ComposerProject
{
    /**
     * composer.json yang telah di-parse.
     * 
     * @var array<string, mixed>
     */
    private array $composer;

    public function __construct(
        private readonly string $basePath
    ) {
        $file = $this->basePath
            . DIRECTORY_SEPARATOR
            . 'composer.json';

        if (!is_file($file)) {
            throw new RuntimeException(
                "Composer.json not found at [{$file}]"
            );
        }

        $content = file_get_contents($file);

        $composer = json_decode($content, true);

        if (
            !is_array($composer)
            || json_last_error() !== JSON_ERROR_NONE
        ) {
            throw new RuntimeException(
                "Invalid composer.json"
            );
        }

        $this->composer = $composer;
    }

    public function rootNamespace(): string
    {
        $autoload = $this->composer['autoload']['psr-4'] ?? [];

        if ($autoload === []) {
            throw new RuntimeException("No PSR-4 namespace found.");
        }

        return rtrim(
            array_key_first($autoload),
            '\\'
        );
    }


    public function rootDirectory(): string
    {
        $autoload = $this->composer['autoload']['psr-4'] ?? [];

        if ($autoload === []) {
            throw new RuntimeException("No PSR-4 directory found.");
        }

        return rtrim(
            array_values($autoload)[0],
            '/\\'
        );
    }


    public function namespace(string $segment): string
    {
        return $this->rootNamespace()
            . '\\'
            . trim(
                $segment,
                '\\'
            );
    }


    public function path(string $segment): string
    {
        return $this->basePath
            . DIRECTORY_SEPARATOR
            . $this->rootDirectory()
            . DIRECTORY_SEPARATOR
            . str_replace(
                ['\\', '/'],
                DIRECTORY_SEPARATOR,
                trim($segment, '\\/')
            );
    }

    public function basePath(): string
    {
        return $this->basePath;
    }
}
