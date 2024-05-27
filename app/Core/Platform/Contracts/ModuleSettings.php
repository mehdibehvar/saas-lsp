<?php

namespace App\Core\Platform\Contracts;

interface ModuleSettings
{
    public function tabs(): array;

    public function content(): string;
}
