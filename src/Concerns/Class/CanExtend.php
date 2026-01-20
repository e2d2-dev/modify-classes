<?php

namespace Betta\ModifyClasses\Concerns\Class;

trait CanExtend
{
    protected ?string $extendsName;

    protected ?string $extendsClass;

    protected function getExtendsName(): ?string
    {
        return $this->extendsName ??= ! $this->classExtends()
            ? null
            : $this->getDescriptor()
                ->after('extends')
                ->before('implements')
                ->trim();
    }

    protected function classExtends(): ?string
    {
        return $this->getDescriptor()->contains('extends');
    }

    protected function getExtendsClass(): ?string
    {
        return $this->extendsClass ??= $this->getImportedClass($this->getExtendsName());
    }
}
