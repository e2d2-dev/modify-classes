<?php

namespace Betta\ModifyClasses\Concerns\Class;

use Illuminate\Support\Collection;

trait CanImplement
{
    protected Collection $implements;

    protected function getImplements(): Collection
    {
        return $this->implements ??= ! $this->getDescriptor()->contains('implements')
            ? collect() :
                $this->getDescriptor()
                    ->after('implements')
                    ->trim()
                    ->remove(' ')
                    ->explode(',')
                    ->mapWithKeys(fn (string $item) => [$item => $this->getImportedClass($item)]);
    }

    protected function hasImplements(): bool
    {
        return $this->getImplements()->isNotEmpty();
    }
}
