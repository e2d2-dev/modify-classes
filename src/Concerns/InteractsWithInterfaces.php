<?php

namespace Betta\ModifyClasses\Concerns;

trait InteractsWithInterfaces
{
    protected function injectInterface(): void
    {
        if ($this->implementsInterface()) {
            return;
        }
        $this->injectImport($this->getInjectable());

        $this->injectDescriptor();
    }

    protected function implementsInterface(): bool
    {
        return $this->class instanceof $this->injectable;
    }
}
