<?php

namespace Betta\ModifyClasses;

use Betta\ModifyClasses\Concerns\CanInject;
use Betta\ModifyClasses\Concerns\CanRemove;
use Betta\ModifyClasses\Concerns\CanReset;
use Betta\ModifyClasses\Concerns\HasType;
use Betta\ModifyClasses\Concerns\InteractsWithClass;
use Betta\ModifyClasses\Concerns\InteractsWithTraits;
use Stringable;

class Modifier implements Stringable
{
    use CanInject;
    use CanRemove;
    use CanReset;
    use HasType;
    use InteractsWithClass;
    use InteractsWithTraits;

    protected bool $shouldRunPint = true;

    public function __construct(
        protected string $class
    ) {
        $this->read();
    }

    /** @param class-string $class  */
    public static function make(string $class): static
    {
        return new static($class);
    }

    public function __toString(): string
    {
        return $this->buffer;
    }

    public function toString(): string
    {
        return $this->__toString();
    }
}
