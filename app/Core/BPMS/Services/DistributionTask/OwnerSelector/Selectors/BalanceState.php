<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors;

use Illuminate\Support\Arr;

class BalanceState
{
    private static self $instance;

    private array $ownersState = [];

    private function __construct()
    {
    }

    protected function __clone(): void
    {
    }

    public function __wakeup(): void
    {
        throw new \Exception('Cannot unserialize a BalanceState.');
    }

    public static function getInstance(): self
    {
        if (!isset(self::$instance) || empty(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function selectIdleOwner(array $availableOwnerIds): int
    {
        $selectedOwnerId = $this->getOwnerIdWithFewestTasks($availableOwnerIds);
        if ($selectedOwnerId === null) {
            $selectedOwnerId = (int) Arr::random($availableOwnerIds);
        }
        $this->updateOwnerState($selectedOwnerId, $availableOwnerIds);

        return $selectedOwnerId;
    }

    public function updateOwnerState(int $selectedOwnerId, array $availableOwnerIds = []): void
    {
        $currentTaskCount                    = (int) ($this->ownersState[$selectedOwnerId] ?? 0);
        $this->ownersState[$selectedOwnerId] = $currentTaskCount + 1;

        foreach ($availableOwnerIds as $ownerId) {
            if (isset($this->ownersState[$ownerId])) {
                continue;
            }

            $this->ownersState[$ownerId] = 0;
        }
    }

    private function getOwnerIdWithFewestTasks(array $availableOwners): ?int
    {
        if (empty($this->ownersState)) {
            return null;
        }

        $minOwnerId = null;
        $minValue   = PHP_INT_MAX;

        foreach ($this->ownersState as $ownerId => $taskCount) {
            if (\in_array($ownerId, $availableOwners, true) && $taskCount < $minValue) {
                $minOwnerId = $ownerId;
                $minValue   = $taskCount;
            }
        }

        return $minOwnerId;
    }
}
