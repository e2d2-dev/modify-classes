<?php

namespace Betta\ModifyClasses\Concerns\Class;

use Illuminate\Support\Collection;
use Illuminate\Support\Stringable;

trait HasDescriptor
{
    protected Stringable $descriptor;

    protected function getDescriptor(): Stringable
    {
        return $this->descriptor ??= $this->getRawDescriptor()
            ->before('//')
            ->before('/*')
            ->trim()
            ->trim("\n")
            ->trim("\t");
    }

    protected function getRawDescriptor(): Stringable
    {
        return $this->buffer
            ->after("class {$this->getClassBasename()}")
            ->ltrim()
            ->before("\n{");
    }

    protected function injectDescriptor(): void
    {
        $replace = $this->getRawDescriptor();

        if ($replace->contains('//')) {
            $replace = $replace->before('//')->rtrim();
        }

        $this->buffer = $this->buffer->replace(
            $replace->toString(),
            $this->constructDescriptor()
        );
    }

    protected function constructDescriptor(): string
    {
        $result = [];

        if ($this->getExtendsName()) {
            $result[] = "extends {$this->getExtendsName()}";
        }

        $implements = $this->constructImplements();

        if ($implements->count()) {
            $result[] = 'implements '.$implements->implode(', ');
        }

        return implode(' ', $result);
    }

    protected function constructImplements(): Collection
    {
        return $this->getImplements()
            ->reject(fn ($interface) => $interface === $this->getRemoveable())
            ->flip()
            ->push(
                class_basename($this->getInjectable())
            )
            ->filter()
            ->values()
            ->unique();
    }
}
