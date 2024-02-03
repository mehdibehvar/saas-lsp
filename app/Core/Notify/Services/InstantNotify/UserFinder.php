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

namespace App\Core\Notify\Services\InstantNotify;

use App\Core\Notify\Services\InstantNotify\DTOs\ExceptDto;
use App\Core\Notify\Services\InstantNotify\DTOs\SendToDto;

class UserFinder
{
    public function __construct(
        private readonly SendToDto $sendTo,
        private readonly ExceptDto $except
    ) {
    }

    /**
     * @return array<integer>
     */
    public function getUserIds(): array
    {
        $userIds       = $this->findSendToUserIds();
        $exceptUserIds = $this->findExceptUserIds();

        return array_values(array_diff($userIds, $exceptUserIds));
    }

    private function findSendToUserIds(): array
    {
        if (null === $this->sendTo->batches) {
            return $this->sendTo->userIds ?? [];
        }

        return array_merge(
            $this->sendTo->userIds ?? [],
            $this->findUserIdsFromBatches($this->sendTo->batches)
        );
    }

    private function findExceptUserIds(): array
    {
        if (null === $this->except->batches) {
            return $this->except->userIds ?? [];
        }

        return array_merge(
            $this->except->userIds ?? [],
            $this->findUserIdsFromBatches($this->except->batches)
        );
    }

    private function findUserIdsFromBatches(array $batches): array
    {
        return (new BatchHandler($batches))->handle();
    }
}
