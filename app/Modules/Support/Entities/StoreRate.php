<?php

namespace App\Modules\Support\Entities;

use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class StoreRate
{
    public static function rate(User $user, Model $entity)
    {
        if (in_array($user->id, $entity->vote_users->allIds())) {
            $entity->votes_sum--;
            if (($key = array_search($user->id, $entity->vote_users->user_votes)) !== false) {
                unset($entity->vote_users->user_votes[$key]);
            }
        }else {
            $entity->votes_sum++;
            $entity->vote_users->user_votes[] = $user->id;
        }
        $entity->save();
    }
}
