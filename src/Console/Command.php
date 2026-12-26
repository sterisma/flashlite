<?php

namespace Sterisma\Flashlite\Console;

use Sterisma\Flashlite\Console\Contracts\CommandInterface;

abstract class Command implements CommandInterface
{
    /**
     * Nama command.
     */
    abstract public function signature(): string;

    /**
     * Deskripsi command.
     */
    abstract public function description(): string;

    /**
     * Jalankan command.
     */
    abstract public function handle(
        array $arguments = []
    ): int;

    protected function line(
        string $message
    ): void {

        echo $message . PHP_EOL;
    }

    protected function success(
        string $message
    ): void {

        echo "\033[32m{$message}\033[0m"
            . PHP_EOL;
    }

    protected function error(
        string $message
    ): void {

        echo "\033[31m{$message}\033[0m"
            . PHP_EOL;
    }


    protected function warning(
        string $message
    ): void {

        echo "\033[33m{$message}\033[0m"
            . PHP_EOL;
    }
}
