<?php

namespace Sterisma\Flashlite\Console;

final class PhpExecutableLocator
{
    /**
     * Locate PHP executable.
     */
    public function locate(): string
    {
        /*
         * PHP yang sedang menjalankan Flashlite.
         */
        if (defined('PHP_BINARY')) {
            return PHP_BINARY;
        }

        /*
         * Fallback.
         */
        return PHP_BINDIR
            . DIRECTORY_SEPARATOR
            . 'php';
    }
}
