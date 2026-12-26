<?php

namespace Sterisma\Flashlite\Console\Generators;

final class ViewConfigGenerator
    extends AbstractConfigGenerator
{
    protected function fileName(): string
    {
        return 'view';
    }

    protected function stubName(): string
    {
        return 'view.stub';
    }
}