<?php

namespace Betta\ModifyClasses\Concerns;

use Illuminate\Support\Stringable;

trait HasBuffer
{
    use InteractsWithPint;

    protected Stringable $buffer;

    protected Stringable $filename;

    protected function read(): static
    {
        $this->buffer = str(file_get_contents($this->getFilename()));

        return $this;
    }

    public function save(): bool
    {
        file_put_contents($this->getFilename(), $this->buffer);

        $this->runPint($this->getFilename());

        return true;
    }

    protected function getFilename(): Stringable
    {
        return $this->filename ??= str($this->getReflection()->getFileName());
    }
}
