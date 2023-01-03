<?php

namespace Modules\Support\Entities\ValueObjects;

use Core\User\Entities\User;

class VoteUsersObject
{
    private static int $maxUsers = 5;

    private array $users = [];

    public function __construct(
        public array $user_votes,
        public array $mentor_votes,
        public array $teacher_votes,
    ) {
    }

    public static function getEmptyObject(): self
    {
        return new self([], [], []);
    }

    public function allIds(): array
    {
        return array_merge($this->teacher_votes, $this->mentor_votes, $this->user_votes);
    }

    public function getUsers(): array
    {
        if (! empty($this->users)) {
            return $this->users;
        }

        $userIds = collect(array_merge($this->teacher_votes, $this->mentor_votes, $this->user_votes))
            ->take(static::$maxUsers);

        // TODO: add thumbnail property to users.
        $this->users = User::query()
            ->whereIn('id', $userIds)
            ->pluck('display_name')
            ->toArray();

        return $this->users;
    }
}
