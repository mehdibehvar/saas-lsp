<?php

namespace App\Modules\Messenger\React\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Modules\Messenger\Message\Events\Reacted;
use App\Modules\Messenger\Message\Entities\Message;
use App\Modules\Messenger\React\Requests\Api\V1\ReactRequest;

class ReactController extends Controller
{
    public function store(Message $message, ReactRequest $request)
    {
        $user = auth()->user();

        $type = $request->get('type');
        $conversation = $message->conversation;
        $user->reactTo($message, $type);
        $message->touch();

        broadcast(new Reacted(auth()->user(), $message, $conversation, 'store', $type))->toOthers();

        return response()->json([
            'success' => true,
        ]);
    }

    public function destroy(Message $message)
    {
        $user = auth()->user();

        $user->removeReactionFrom($message);
        $message->touch();

        $conversation = $message->conversation;

        broadcast(new Reacted(auth()->user(), $message, $conversation, 'destroy'))->toOthers();

        return response()->json([
            'success' => true,
        ]);
    }
}
