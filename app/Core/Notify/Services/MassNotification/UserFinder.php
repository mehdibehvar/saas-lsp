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
     * @return array<integer>
     */
    public function getUserInfo($content): array
    {
        if($content->getRemoveDuplicateUsers()){
            $serialized = array_map('serialize', $this->findSendToUserInfo($content->getChannels()));
            $userInfo = array_map('unserialize', array_unique($serialized));
        }else{
            $userInfo = $this->findSendToUserInfo($content->getChannels());
        }

        $serialized = array_map('serialize', $this->findExceptUserInfo());
        $exceptUserInfo = array_map('unserialize', array_unique($serialized));
        $diff = array_diff(array_map('serialize', $userInfo), array_map('serialize', $exceptUserInfo));
         return array_map('unserialize', $diff);
    }

    private function findSendToUserInfo($chanels): array
    {
        $users=[];
        if($this->sendTo->userIds != null) {
            if(in_array('email', $chanels) && in_array('sms', $chanels)) {
                $users = User::whereIn('id', $this->sendTo->userIds)->get(['id', 'email', 'mobile'])->makeHidden('full_name')->toArray();
            }elseif(in_array('email', $chanels)) {
                $users = User::whereNotNull('email')->whereIn('id', $this->sendTo->userIds)->get(['id', 'email', 'mobile'])->makeHidden('full_name')->toArray();
            }elseif(in_array('sms', $chanels)) {
                $users = User::whereNotNull('mobile')->whereIn('id', $this->sendTo->userIds)->get(['id', 'email', 'mobile'])->makeHidden('full_name')->toArray();
            }
        }

        if (null == $this->sendTo->batches) {
            return $users;
        }
        dd($this->findUserInfoFromBatches($this->sendTo->batches,$chanels));
//        return array_merge($users,
//            $this->findUserInfoFromBatches($this->sendTo->batches)
//        );
    }

    private function findExceptUserInfo(): array
    {
        $users=[];
        if($this->rejectFor->userIds != null)
        {
            $users = User::whereIn('id',$this->rejectFor->userIds)->get(['id','email','mobile'])->makeHidden('full_name')->toArray();
        }

        if (null == $this->rejectFor->batches) {
            return $users;
        }

        return array_merge(
            $users,
            $this->findUserInfoFromBatches($this->rejectFor->batches)
        );
    }

    private function findUserInfoFromBatches(array $batches,$chanels): array
    {
        return (new UserFinderFromSelects(BatchNormalizer::normalize($batches)))
            ->getUserInfo($chanels);
    }

//    public function getUserIds(): array
//    {
//        $userIds       = $this->findSendToUserIds();
//        $exceptUserIds = $this->findExceptUserIds();
//        return array_values(array_diff($userIds, $exceptUserIds));
//    }

//    private function findSendToUserIds(): array
//    {
//        if (null === $this->sendTo->batches) {
//            return $this->sendTo->userIds ?? [];
//        }
//
//        return array_merge(
//            $this->sendTo->userIds ?? [],
//            $this->findUserIdsFromBatches($this->sendTo->batches)
//        );
//    }

//    private function findExceptUserIds(): array
//    {
//        if (null === $this->rejectFor->batches) {
//            return $this->rejectFor->userIds ?? [];
//        }
//
//        return array_merge(
//            $this->rejectFor->userIds ?? [],
//            $this->findUserIdsFromBatches($this->rejectFor->batches)
//        );
//    }

//    private function findUserIdsFromBatches(array $batches): array
//    {
//        return (new UserFinderFromSelects(BatchNormalizer::normalize($batches)))
//            ->getUserIds();
//    }
}



