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
use App\Core\Notify\DTOs\RecipientSelectorDto;
use App\Core\Notify\Utilities\BatchNormalizer;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class RecipientFinder
{
    public function __construct(
        private readonly RecipientSelectorDto  $sendTo,
        private readonly ?RecipientSelectorDto $rejectFor,
        private readonly bool                  $withDuplicatedUsers = false,
    ) {
    }

    /**
     * @return array<int>
     */
    public function getRecipientsInfo(): array
    {
        $userInfo = $this->findRecipientsInfo($this->sendTo);
        $exceptUserInfo = $this->findRecipientsInfo($this->rejectFor);
        $diff = array_diff(
            array_map('serialize', $userInfo),
            array_map('serialize', $exceptUserInfo)
        );

        if ($this->withDuplicatedUsers) {
            return array_map('unserialize', $diff);
        }

        return $this->getUniqueRecipients(array_map('unserialize', $diff));
    }

    private function findRecipientsInfo(?RecipientSelectorDto $data): array
    {
        $users = [];
        if (is_null($data)) {
            return $users;
        }

        if (! empty($data->getUserIds()) || ! empty($data->getEmails()) || ! empty($data->getMobiles())) {
            $users = User::query()
                ->where(function (Builder $query) use ($data) {
                    $query
                        ->whereIn('id', $data->getUserIds())
                        ->orWhereIn('email', $data->getEmails())
                        ->orWhereIn('mobile', $data->getMobiles());
                })
                ->get(['id', 'email', 'mobile', 'username', 'display_name'])
                ->makeHidden('full_name')
                ->toArray();
        }

        if (! empty($data->getBatches())) {
            $users = array_merge($users, $this->findRecipientsInfoFromBatches($data->getBatches()));
        }

        return $users;
    }

    private function findRecipientsInfoFromBatches(array $batches): array
    {
        return (new UserFinderFromSelects(BatchNormalizer::normalize($batches)))
            ->getUserInfo();
    }

    private function getUniqueRecipients(array $recipients)
    {
        $uniqueRecipients = [];
        foreach ($recipients as $recipient) {
            if (null !== $recipient['id'] && in_array($recipient['id'], array_column($uniqueRecipients, 'id'))) {
                continue;
            }

            if (null !== $recipient['email'] && in_array($recipient['email'], array_column($uniqueRecipients, 'email'))) {
                continue;
            }

            if (null !== $recipient['mobile'] && in_array($recipient['mobile'], array_column($uniqueRecipients, 'mobile'))) {
                continue;
            }

            $uniqueRecipients[] = $recipient;
        }

        return $uniqueRecipients;
    }
}
