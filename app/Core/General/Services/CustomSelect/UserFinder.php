<?php

namespace App\Core\General\Services\CustomSelect;

class UserFinder
{
    public function __construct(
        private readonly array $selects,
    ) {
    }

    public function getUserIds(): array
    {
        $userIds = [];
        foreach ($this->selects as $tableName => $ids) {
            $selector = EnumSelectors::from($tableName)->getSelector();
            $userIds = array_merge($userIds, $selector->findUserIds($ids));
        }

        return $userIds;
    }

    // Select 'id', 'email', 'mobile', 'username', 'display_name'
    public function getUserInfo(): array
    {
        $userInfo = [];
        foreach ($this->selects as $tableName => $ids) {
            $selector = EnumSelectors::from($tableName)->getSelector();
            $userInfo = array_merge($userInfo, $selector->findUserInfo($ids));
        }
        return $userInfo;
    }
}
