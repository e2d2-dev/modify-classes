<?php

namespace Betta\ModifyClasses\Concerns;

trait CanReset
{
    protected function reset(): void
    {
        $this->injectable = null;
        $this->injectableType = null;
        $this->removeable = null;
        $this->removeableType = null;
    }
}
