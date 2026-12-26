<?php

namespace Sterisma\Flashlite\Console;

final class Kernel
{
    public function __construct(
        private readonly CommandRegistry $registry,
        private readonly string $phpBinary
    ) {}

    public function phpBinary(): string
    {
        return $this->phpBinary;
    }

    public function handle(
        array $argv
    ): int {

        $signature =
            $argv[1] ?? 'list';

        $command = $this->registry->get($signature);

        if (!$command) {

            echo "Command {$signature} not found."
                . PHP_EOL;

            return 1;
        }

        return $command->handle(
            array_slice(
                $argv,
                2
            )
        );
    }
}
