<?php

namespace Betta\ModifyClasses\Concerns;

use ReflectionClass;

trait HasReflection
{
    protected ReflectionClass $reflection;

    protected function getReflection(): ReflectionClass
    {
        return $this->reflection ??= new ReflectionClass($this->class);
    }
}
