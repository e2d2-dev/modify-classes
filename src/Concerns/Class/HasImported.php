<?php

namespace Betta\ModifyClasses\Concerns\Class;

use Illuminate\Support\Stringable;

trait HasImported
{
    protected function getClassImportLine(string $name): Stringable
    {
        return $this->buffer
            ->after($this->getClassNamespace().';')
            ->trim()
            ->before('class ')
            ->beforeLast("\n")
            ->explode('use ')
            ->filter(fn ($line) => str($line)->afterLast('\\')->contains($name))
            ->map(fn ($line) => str($line)->remove(';')->trim())
            ->first();
    }

    protected function getImportedClass(string $name): string
    {
        return match (true) {
            class_exists($name) => $name,
            $this->importedIsAlias($name) => $this->getClassImportLine($name)->before(' as ')->trim()->toString(),
            default => $this->getClassImportLine($name)->toString(),
        };
    }

    protected function importedIsAlias(string $name): bool
    {
        return $this->getClassImportLine($name)->contains(' as ');
    }
}
