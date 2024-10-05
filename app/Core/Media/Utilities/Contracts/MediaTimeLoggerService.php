<?php
namespace App\Core\Media\Utilities\Contracts;

interface MediaTimeLoggerService
{
    public function start(string $processName): self;
    public function finish(string $processName): void;
    public function log(): void;
}
