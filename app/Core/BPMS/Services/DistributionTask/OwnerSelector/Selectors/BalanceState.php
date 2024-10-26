<?php

namespace App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors;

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

    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize a BalanceState.");
    }

    public static function getInstance(): self
    {
        if (!isset(self::$instance) || empty(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getOwnerIdWithFewestTasks(array $availableOwners): ?int
    {
        if (empty($this->ownersState)) {
            return null;
        }

        $minOwnerId = null;
        $minValue = PHP_INT_MAX;

        foreach ($this->ownersState as $ownerId => $taskCount) {
            if (in_array($ownerId, $availableOwners) && $taskCount < $minValue) {
                $minOwnerId = $ownerId;
                $minValue = $taskCount;
            }
        }

        return $minOwnerId;
    }

    public function updateOwnerState(int $ownerId): void
    {
        $currentTaskCount = $this->ownersState[$ownerId] ?? 0;
        $this->ownersState[$ownerId] = $currentTaskCount + 1;
    }
}
