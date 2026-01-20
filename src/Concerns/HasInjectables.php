<?php

namespace Betta\ModifyClasses\Concerns;

trait HasInjectables
{
    use InteractsWithInterfaces;

    protected ?string $injectable = null;

    protected ?string $injectableType = null;

    public function getInjectable(): ?string
    {
        return $this->injectable;
    }

    protected function injectableType(): void
    {
        $this->injectableType = $this->getType($this->getInjectable());
    }

    protected function getInjectableName(): string
    {
        return class_basename($this->getInjectable());
    }

    protected function getInjectableType(): string
    {
        return $this->injectableType;
    }
}
