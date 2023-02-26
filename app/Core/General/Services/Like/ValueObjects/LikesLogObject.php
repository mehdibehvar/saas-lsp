<?php

namespace App\Core\General\Services\Like\ValueObjects;

use App\Core\User\Entities\User;

class LikesLogObject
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
        return array_merge(
            array_keys($this->teacher_votes),
            array_keys($this->mentor_votes),
            array_keys($this->user_votes)
        );
    }

    public function getUsers(): array
    {
        if (! empty($this->users)) {
            return $this->users;
        }

        $userIds = collect($this->allIds())
            ->take(static::$maxUsers);

        // TODO: add thumbnail property to users.
        $this->users = User::query()
            ->whereIn('id', $userIds)
            ->pluck('display_name')
            ->toArray();

        return $this->users;
    }
}
