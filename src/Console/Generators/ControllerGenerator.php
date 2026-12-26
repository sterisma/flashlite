<?php

namespace Sterisma\Flashlite\Console\Generators;

final class ControllerGenerator
extends Generator
{
    protected function stubName(): string
    {
        return 'controller.stub';
    }

    protected function namespaceSegment(): string
    {
        return 'Controllers';
    }

    protected function destinationSegment(): string
    {
        return 'Controllers';
    }
}
