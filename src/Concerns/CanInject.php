<?php

namespace Betta\ModifyClasses\Concerns;

trait CanInject
{
    use HasInjectables;

    public function addMany(array $injectables): static
    {
        foreach ($injectables as $injectable) {
            $this->add($injectable);
        }
        return $this;
    }

    public function add(string $injectable): static
    {
        $this->injectable = $injectable;
        $this->injectableType();
        $this->handleInjectable();
        $this->reset();

        return $this;
    }

    protected function injectAfter($needle, $inject): void
    {
        $this->buffer = str($this->buffer)
            ->before($needle)
            ->append($needle)
            ->append($inject)
            ->append(
                str($this->buffer)->after($needle)
            );
    }

    protected function handleInjectable(): void
    {
        match ($this->getInjectableType()) {
            'interface' => $this->injectInterface(),
            'trait' => $this->injectTrait(),
        };
    }

    protected function injectUse(): void
    {
        $use = "use {$this->getInjectableName()}";

        if ($this->buffer->contains($use)) {
            $name = $this->getInjectableName();
            $replace = $this->buffer
                ->after($this->getRawDescriptor()->toString())
                ->before($name)
                ->afterLast("\n")
                ->append($name)
                ->toString();

            $this->buffer = $this->buffer->replace($replace, "\t$use");

            return;
        }

        $replace = $this->buffer->after(
            $this->getRawDescriptor()->toString()
        )->after('{');

        $this->buffer = $this->buffer->replace($replace, $replace->prepend("\n\t$use;"));
    }
}
