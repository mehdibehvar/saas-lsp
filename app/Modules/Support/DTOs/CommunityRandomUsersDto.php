<?php

namespace App\Modules\Support\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class CommunityRandomUsersDto implements RichCollectorDTOs
{
    private int $usersCount;

    public static function arguments(array $data)
    {
        $self = new self();

        $self->usersCount = $data['users_count'] ?? config('support.default_community_users_count');

        return $self;
    }

    public function getUsersCount(): int
    {
        return $this->usersCount;
    }

    public function setUsersCount(int $usersCount): self
    {
        $this->usersCount = $usersCount;

        return $this;
    }
}
