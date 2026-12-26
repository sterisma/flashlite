<?php

namespace Sterisma\Flashlite\Console\Contracts;

interface CommandInterface
{
    public function signature(): string;

    public function description(): string;

    public function handle(
        array $arguments = []
    ): int;
}
