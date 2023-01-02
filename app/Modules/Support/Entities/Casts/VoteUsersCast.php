<?php

namespace Modules\Support\Entities\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Modules\Support\Entities\ValueObjects\VoteUsersObject;
use Modules\Support\Exceptions\TopicException;

class VoteUsersCast implements CastsAttributes
{
    public function get($model, $key, $value, $attributes): VoteUsersObject
    {
        $userVotes = json_decode($value, true);

        return new VoteUsersObject(
            $userVotes['user_votes'] ?? [],
            $userVotes['mentor_votes'] ?? [],
            $userVotes['teacher_votes'] ?? [],
        );
    }

    /**
     * @throws \Modules\Support\Exceptions\TopicException
     */
    public function set($model, $key, $value, $attributes)
    {
        if (! $value instanceof VoteUsersObject) {
            throw TopicException::invalidArgument();
        }

        return json_encode([
                               'user_votes' => $value->user_votes,
                               'mentor_votes' => $value->mentor_votes,
                               'teacher_votes' => $value->teacher_votes,
                           ], JSON_UNESCAPED_UNICODE);
    }
}
