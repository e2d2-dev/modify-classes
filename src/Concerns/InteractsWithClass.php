<?php

namespace Betta\ModifyClasses\Concerns;

use Betta\ModifyClasses\Concerns\Class\CanExtend;
use Betta\ModifyClasses\Concerns\Class\CanImplement;
use Betta\ModifyClasses\Concerns\Class\HasDescriptor;
use Betta\ModifyClasses\Concerns\Class\HasImported;

trait InteractsWithClass
{
    use CanExtend;
    use CanImplement;
    use HasBuffer;
    use HasDescriptor;
    use HasImported;
    use HasReflection;
    use InteractsWithImports;

    protected function getClassNamespace(): string
    {
        return $this->getReflection()->getNamespaceName();
    }

    protected function getClassBasename(): string
    {
        return $this->getReflection()->getShortName();
    }
}
