<?php

namespace Sterisma\Flashlite\Console\Generators;

use RuntimeException;
use Sterisma\Flashlite\Console\Support\ComposerProject;

class ViewGenerator
{
    private string $stubName = 'view.stub';
    private string $destinationSegment = 'views';
    private string $layoutSegment = 'layout';
    private string $layoutStub = 'layout.stub';

    public function __construct(
        protected readonly ComposerProject $project
    ) {}

    /**
     * Generate file.
     * 
     * @param string $path view path. ditulis dengan format: 'folder/file'
     */
    public function generate(string $path): string
    {
        $pathSegments = explode("/", $path);

        // jika folder = layout, tolak!
        if (strtolower($pathSegments[0]) === $this->layoutSegment) {
            throw new RuntimeException(
                "layout directory is reserved.\n Choose different name"
            );
        }

        // seharusnya menghasilkan basepath/root/views/folder/file.php
        $destination = $this->destination($pathSegments[0], $pathSegments[1]);

        // basepath/root/views/folder
        $directory = dirname($destination);

        // jika root/views tidak ada maka buat foldernya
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
            $this->compile($pathSegments[1])
        );

        // sebelum return path, generate layout dulu
        $this->generateLayout();

        return $destination;
    }

    private function generateLayout(): void
    {
        $basePath = $this->project->basePath();

        // seharusnya menghasilkan: 
        // basepath/root/views/layout/layout.php
        $destination = $basePath
            . DIRECTORY_SEPARATOR
            . $this->project->rootDirectory()
            . DIRECTORY_SEPARATOR
            . $this->destinationSegment
            . DIRECTORY_SEPARATOR
            . $this->layoutSegment
            . DIRECTORY_SEPARATOR
            . "layout.php";

        $directory = dirname($destination);

        if (!is_dir($directory)) {
            mkdir(
                $directory,
                0777,
                true
            );
        }

        if (!file_exists($destination)) {
            file_put_contents(
                $destination,
                $this->stub($this->layoutStub)
            );
        }
    }

    /**
     * Lokasi file hasil generate.
     */
    protected function destination(string $folder, string $filepath): string
    {
        return $this->project->path(
            $this->destinationSegment
        )
            . DIRECTORY_SEPARATOR
            . $folder
            . DIRECTORY_SEPARATOR
            . $filepath
            . '.php';
    }

    /**
     * Compile stub.
     */
    protected function compile(
        string $path
    ): string {

        return str_replace(
            '{{ content }}',
            $path,
            $this->stub($this->stubName)
        );
    }

    /**
     * Ambil isi stub.
     */
    protected function stub(string $stubName): string
    {
        $path = dirname(__DIR__)
            . DIRECTORY_SEPARATOR
            . 'Stubs'
            . DIRECTORY_SEPARATOR
            . $stubName;

        if (!file_exists($path)) {

            throw new RuntimeException(
                "Stub not found [{$path}]"
            );
        }

        return file_get_contents($path);
    }
}
