<?php

namespace Betta\ModifyClasses\Concerns;

trait HasType
{
    protected function getType(string $class): string
    {
        return match (true) {
            interface_exists($class) => 'interface',
            trait_exists($class) => 'trait',
            default => throw new \Exception('Unsupported type')
        };
    }
}
