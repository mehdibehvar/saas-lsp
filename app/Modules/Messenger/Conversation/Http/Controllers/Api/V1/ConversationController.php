<?php

namespace App\Modules\Messenger\Conversation\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Modules\Messenger\Conversation\Enums\ConversationUserStatus;
use App\Modules\Messenger\Conversation\Http\Resources\Api\V1\ConversationResource;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $conversations = auth()
            ->user()
            ->conversations();

        if ($request->filled('q')) {
            $conversations->search(['name'], $request->get('q'));
        }

        $conversations = $conversations->wherePivot('status', ConversationUserStatus::Active->value)
            ->latest('conversations.updated_at')
            ->with('lastMessage.sender')
            ->withCount(['unreadMessages', 'activeUsers'])
            ->paginate();

        return ConversationResource::collection($conversations);
    }
}
