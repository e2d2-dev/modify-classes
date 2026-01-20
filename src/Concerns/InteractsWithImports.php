<?php

namespace Betta\ModifyClasses\Concerns;

trait InteractsWithImports
{
    protected function getInjectableImport(): string
    {
        return "use {$this->getInjectable()};\n";
    }

    protected function injectImport(string $class): void
    {
        if ($this->hasImport($class)) {
            return;
        }

        $this->removeImport($class);

        $this->injectAfter(
            $this->getClassNamespace().";\n\n",
            $this->getInjectableImport(),
        );
    }

    protected function removeImport(string $class): void
    {
        $line = $this->getImportString($class);

        if ($this->importIsCommented($class)) {
            $line = $this->buffer->before($line)->afterLast("\n")->append("$line\n")->toString();
        }

        $this->buffer = $this->buffer->remove($line);
    }

    protected function hasImport(string $class): bool
    {
        return $this->buffer
            ->before('class ')
            ->contains($this->getImportString($class)) && ! $this->importIsCommented($class);
    }

    protected function getImportString(string $class): string
    {
        return "use {$class};";
    }

    protected function importIsCommented(string $class): bool
    {
        return $this->buffer->before($this->getImportString($class))->afterLast("\n")->contains('//');
    }
}
