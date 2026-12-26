<?php

namespace Sterisma\Flashlite\Console;

use Sterisma\Flashlite\Console\Contracts\CommandInterface;

final class CommandRegistry
{
    /**
     * @var array<string, CommandInterface>
     */
    private array $commands = [];

    public function register(
        CommandInterface $command
    ): void {

        $this->commands[$command->signature()] = $command;
    }

    public function get(
        string $signature
    ): ?CommandInterface {

        return $this->commands[$signature] ?? null;
    }

    public function all(): array
    {
        return $this->commands;
    }
}
