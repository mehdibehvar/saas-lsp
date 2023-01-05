<?php

namespace App\Modules\Support\Entities;

use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class StoreRate
{
    public static function rate(User $user, Model $entity)
    {
        if (in_array($user->id, $entity->likes_log->allIds())) {
            $entity->likes--;
            if (($key = array_search($user->id, $entity->likes_log->user_votes)) !== false) {
                unset($entity->likes_log->user_votes[$key]);
            }
        }else {
            $entity->likes++;
            $entity->likes_log->user_votes[] = $user->id;
        }
        $entity->save();
    }
}
