<?php

namespace Betta\ModifyClasses\Concerns;

trait CanRemove
{
    protected ?string $removeable = null;
    protected ?string $removeableType = null;

    public function removeMany(array $injectables): static
    {
        foreach ($injectables as $injectable) {
            $this->remove($injectable);
        }
        return $this;
    }

    public function remove(string $removeable): static
    {
        $this->removeable = $removeable;
        $this->removeableType();
        $this->handleRemoveable();
        $this->reset();

        return $this;
    }

    protected function getRemoveable(): ?string
    {
        return $this->removeable;
    }

    protected function getRemoveableName(): string
    {
        return class_basename($this->getRemoveable());
    }

    protected function removeInterface(): void
    {
        if (! $this->hasInterface()) {
            return;
        }
        $this->injectDescriptor();
        $this->removeImport($this->getRemoveable());
    }

    protected function hasInterface(): bool
    {
        return $this->getImplements()->filter(fn ($interface) => $interface === $this->getRemoveable())->isNotEmpty();
    }

    protected function removeTrait(): void
    {
        $this->removeImport($this->getRemoveable());
        $this->removeUse();
    }

    protected function removeUse(): void
    {
        collect([
            "use {$this->getRemoveable()};",
            "use {$this->getRemoveableName()};",
        ])->each(fn ($line) => $this->buffer = $this->buffer->remove($line));
    }

    protected function handleRemoveable(): void
    {
        match ($this->getRemoveableType()) {
            'interface' => $this->removeInterface(),
            'trait' => $this->removeTrait(),
        };
    }

    public function getRemoveableType(): ?string
    {
        return $this->removeableType;
    }

    protected function removeableType(): void
    {
        $this->removeableType = $this->getType($this->removeable);
    }
}
