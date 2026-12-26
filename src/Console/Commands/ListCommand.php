<?php

namespace Sterisma\Flashlite\Console\Commands;

use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\CommandRegistry;

final class ListCommand
extends Command
{
    public function __construct(
        private readonly CommandRegistry $registry
    ) {}

    public function signature(): string
    {
        return 'list';
    }

    public function description(): string
    {
        return 'List available commands';
    }

    public function handle(
        array $arguments = []
    ): int {

        $this->line('');

        $this->line("Flashlite Console");

        $this->line("---------------------------------------------------------------");

        echo sprintf("%-30s %s", "Command", "Description");
        echo PHP_EOL;

        $this->line("---------------------------------------------------------------");

        foreach (
            $this->registry->all()
            as $command
        ) {

            echo sprintf(
                "%-30s %s",
                $command->signature(),
                $command->description()
            );

            echo PHP_EOL;
        }

        return 0;
    }
}
