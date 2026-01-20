<?php

namespace Betta\ModifyClasses\Concerns;

use Illuminate\Support\Facades\Process;

trait InteractsWithPint
{
    protected function pintAvailable(): bool
    {
        return file_exists($this->getPintExecutable());
    }

    protected function getPintExecutable(): string
    {
        return base_path('vendor/bin/pint');
    }

    protected function getPintCommand(string $file): string
    {
        return "{$this->getPintExecutable()} $file --silent";
    }

    protected function shouldRunPint(): bool
    {
        return $this->shouldRunPint ?? true;
    }

    protected function runPint(string $file): void
    {
        if ($this->pintAvailable() && $this->shouldRunPint()) {
            Process::run(
                $this->getPintCommand($file),
                fn ($output) => dd($output)
            );
        }
    }
}
