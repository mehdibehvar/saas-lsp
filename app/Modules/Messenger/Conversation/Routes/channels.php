<?php

use App\Modules\Messenger\Conversation\Entities\Conversation;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/
Broadcast::channel('conversations.{conversation}', function ($user, Conversation $conversation) {
    if ($conversation
        ->users()
        ->whereUserId($user->id)
        ->exists()) {
        return [
            'id' => $user->id,
            'name' => $user->name,
        ];
    }
});

Broadcast::channel('users.{userId}', function ($user, $userId) {
    return $user->id == $userId;
});
