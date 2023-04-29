<?php

namespace App\Modules\Messenger\Message\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Modules\Messenger\Conversation\Jobs\UpdateLatestDeliveryConversation;
use App\Modules\Messenger\Conversation\Jobs\UpdateLatestSeenOnlineUsersInConversation;
use App\Modules\Messenger\Conversation\Jobs\UpdateLatestSeenUser;
use App\Modules\Messenger\Message\Enums\MessageType;
use App\Modules\Messenger\Message\Http\Resources\Api\V1\MessageResource;
use App\Modules\Messenger\Message\Http\Resources\Api\V1\SearchMessageResource;
use App\Modules\Messenger\Message\Entities\Message;
use App\Modules\Messenger\Message\Events\MessageSent;
use App\Modules\Messenger\Message\Http\Requests\Api\V1\MessageRequest;
use App\Modules\Messenger\Message\Services\UploadFile;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function show($id, Request $request)
    {
        $conversation = auth()
            ->user()
            ->conversations()
            ->findOrFail($id);

        $messages = $conversation
            ->messages()
            ->with([
                'sender',
                'parent',
                'forwarded.conversation',
                'reactions.reactBy',
                'conversation.users'
            ])
            ->paginate(page:$request->get('page',1));

        UpdateLatestSeenUser::dispatch($conversation->id, auth()->id());

        return MessageResource::collection($messages);
    }

    public function comments($conversationId, $messageId)
    {
        $conversation = auth()
            ->user()
            ->conversations()
            ->findOrFail($conversationId);

        $message = $conversation
            ->messages()
            ->whereType(MessageType::Question->value)
            ->whereId($messageId)
            ->firstOrFail();

        $comments = $message
            ->comments()
            ->with([
                'sender',
                'reactions.reactBy',
                'conversation.users',
                'forwarded.conversation',
            ])
            ->paginate();

        return MessageResource::collection($comments);
    }

    public function searchByText($conversationId,Request $request)
    {
        $conversation = auth()
            ->user()
            ->conversations()
            ->findOrFail($conversationId);

        if (!$request->filled('q')){
            return SearchMessageResource::collection([]);
        }

        $messages = Message::where('conversation_id',$conversationId)
            ->search(["content","caption"],$request->get('q'))
            ->get();

        return SearchMessageResource::collection($messages);
    }

    public function searchById($conversationId, $messageId)
    {
        $conversation = auth()
            ->user()
            ->conversations()
            ->findOrFail($conversationId);

        $message = $conversation
            ->messages()
            ->findOrFail($messageId);

        $position = Message::where('conversation_id', $conversationId)
            ->where('id', '>', $messageId)
            ->count();


        $page = (floor($position / 15) + 1);

        $request = new Request();

        $request->replace(['page' => $page]);

        return $this->show($conversationId, $request);
    }

    public function store($id, MessageRequest $request)
    {
        $conversation = auth()
            ->user()
            ->conversations()
            ->findOrFail($id);

        $content = $request->get('content');
        $type = $request->get('type');
        $meta = null;

        if ($request->hasFile('content') &&
            $type != MessageType::Text->value &&
            $type != MessageType::Question->value
        ) {
            [$content, $meta] = UploadFile::handle($request->file('content'));
        }
        $messageData = [
            'user_id' => auth()->id(),
            'conversation_id' => $conversation->id,
            'parent_id' => $request->get('parent_id'),
            'question_id' => $request->get('question_id'),
            'forwarded_id' => $request->get('forwarded_id'),
            'type' => $type,
            'content' => $content,
            'meta' => $meta,
        ];

        $message = Message::create($messageData);

        $conversation->touch();

        broadcast(new MessageSent(auth()->user(), $message, $conversation))->toOthers();
        UpdateLatestDeliveryConversation::dispatch($conversation->id);
        UpdateLatestSeenOnlineUsersInConversation::dispatch($conversation->id, $message->id);

        return MessageResource::make($message);
    }
}
