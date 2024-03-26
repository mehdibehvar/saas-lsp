<?php

namespace App\Services\Switchers\Databases\Contracts;

interface DatabaseSwitcherService
{
    public function getActiveDatabase(): ?string;

    public function applyActiveDatabase(): void;

    public function clearActiveDatabase(): void;

    public function changeActiveDatabase(string $databaseSlug): void;

    public function getDatabaseList(): array;

}
