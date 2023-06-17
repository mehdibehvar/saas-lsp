<?php

namespace App\Core\General\Services\Like;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class StoreLike
{
    public static function store(User $user, Model $entity)
    {
        if (in_array($user->id, $entity->likes_log->allIds())) {
            $entity->likes--;
            // todo: dynamic roles
            if (isset($entity->likes_log->teacher_votes[$user->id])) {
                unset($entity->likes_log->teacher_votes[$user->id]);
            }
            if (isset($entity->likes_log->mentor_votes[$user->id])) {
                unset($entity->likes_log->mentor_votes[$user->id]);
            }
            if (isset($entity->likes_log->user_votes[$user->id])) {
                unset($entity->likes_log->user_votes[$user->id]);
            }
            $isLiked = false;
        } else {
            $entity->likes++;
            $entity->likes_log->user_votes[$user->id] = now()->format('Y-m-d');
            $isLiked = true;
        }
        $entity->save();

        return $isLiked;
    }
}
