<?php

namespace Betta\ModifyClasses\Concerns;

trait InteractsWithTraits
{
    protected function injectTrait(): void
    {
        if ($this->usesTrait()) {
            return;
        }

        $this->injectImport($this->getInjectable());
        $this->injectUse();
    }

    protected function usesTrait(): bool
    {
        return array_key_exists(
            $this->getInjectable(),
            class_uses_recursive($this->class)
        );
    }
}
