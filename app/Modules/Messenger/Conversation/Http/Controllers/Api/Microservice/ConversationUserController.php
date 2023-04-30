<?php

namespace App\Modules\Messenger\Conversation\Http\Controllers\Api\Microservice;

use App\Http\Controllers\Controller;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\Messenger\Conversation\Http\Requests\Api\Microservice\ConversationUserRequest;
use Illuminate\Support\Facades\Log;

class ConversationUserController extends Controller
{
    public function attach(Conversation $conversation, ConversationUserRequest $request)
    {
        $users = (array) $request->get('users');
        foreach ($users as $user) {
            try {
                $conversation->users()->attach($user['id'], [
                    'is_admin' => $user['is_admin'],
                    'permissions' => $user['permissions'],
                ]);
            } catch (\Exception $exception) {
                Log::error('cant attach user to conversation : '.$exception->getMessage());
            }
        }

        return response()->json([
            'success' => true,
        ]);
    }

    public function detach(Conversation $conversation, ConversationUserRequest $request)
    {
        $users = $request->get('users');
        foreach ($users as $user) {
            $conversation->users()->where('user_id', $user)->delete();
        }

        return response()->json([
            'success' => true,
        ]);
    }
}
