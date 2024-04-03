<?php

declare(strict_types=1);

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

namespace App\Core\Notify\Services\MassNotification;

use App\Core\General\Services\CustomSelect\UserFinder as UserFinderFromSelects;
use App\Core\Notify\DTOs\RejectFor;
use App\Core\Notify\DTOs\SendToDto;
use App\Core\Notify\Utilities\BatchNormalizer;
use App\Core\User\Entities\User;

class UserFinder
{
    public function __construct(
        private readonly SendToDto $sendTo,
        private readonly RejectFor $rejectFor
    ) {
    }

    /**
     * @return array<int>
     */
    public function getUsersInfo(): array
    {
        $userInfo = $this->findSendToUserInfo();
        $exceptUserInfo = $this->findExceptUserInfo();
        $diff = array_diff(array_map('serialize', $userInfo), array_map('serialize', $exceptUserInfo));

        return array_map('unserialize', $diff);
    }

    private function findSendToUserInfo(): array
    {
        $users = [];
        if ($this->sendTo->userIds !== null) {
            $users = User::whereIn('id', $this->sendTo->userIds)->get(['id', 'email', 'mobile'])
                ->makeHidden('full_name')->toArray();
        }

        if ($this->sendTo->batches === null) {
            return $users;
        }

        return array_merge(
            $users,
            $this->findUserInfoFromBatches($this->sendTo->batches)
        );
    }

    private function findExceptUserInfo(): array
    {
        $users = [];
        if ($this->rejectFor->userIds !== null) {
            $users = User::whereIn('id', $this->rejectFor->userIds)->get(['id', 'email', 'mobile'])
                ->makeHidden('full_name')->toArray();
        }

        if ($this->rejectFor->batches === null) {
            return $users;
        }

        return array_merge(
            $users,
            $this->findUserInfoFromBatches($this->rejectFor->batches)
        );
    }

    private function findUserInfoFromBatches(array $batches): array
    {
        return (new UserFinderFromSelects(BatchNormalizer::normalize($batches)))
            ->getUserInfo();
    }
}
