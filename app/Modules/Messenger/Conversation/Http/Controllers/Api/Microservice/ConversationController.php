<?php

namespace App\Modules\Messenger\Conversation\Http\Controllers\Api\Microservice;

use App\Http\Controllers\Controller;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\Messenger\Conversation\Http\Requests\Api\Microservice\ConversationRequest;
use App\Modules\Messenger\Conversation\Http\Resources\Api\Microservice\ConversationResource;
use Illuminate\Support\Facades\Log;

class ConversationController extends Controller
{
    public function index()
    {
        $conversations = Conversation::with('creator')->latest()->paginate();

        return ConversationResource::collection($conversations);
    }

    public function store(ConversationRequest $request)
    {
        $conversation = Conversation::create($request->validated());
        $this->addUsersToConversation($conversation, $request);

        return response()->json([
            'status_code' => 200,
            'data' => [
                'conversation' => ConversationResource::make($conversation->load('creator')),
            ],
        ]);
    }

    public function edit(Conversation $conversation)
    {
        return response()->json([
            'status_code' => 200,
            'data' => [
                'conversation' => ConversationResource::make($conversation),
            ],
        ]);
    }

    public function update(ConversationRequest $request, Conversation $conversation)
    {
        $conversation->update($request->validated());

        return response()->json([
            'status_code' => 200,
            'data' => [
                'conversation' => ConversationResource::make($conversation),
            ],
        ]);
    }

    public function destroy(Conversation $conversation)
    {
        $conversation->delete();

        return response()->json([
            'status_code' => 200,
        ]);
    }

    private function addUsersToConversation(Conversation $conversation, ConversationRequest $request)
    {
        $users = (array)$request->get('users');

        foreach ($users as $user) {
            try {
                $conversation->users()->attach($user['id'], [
                    'is_admin' => $user['is_admin'],
                    'permissions' => $user['permissions'],
                ]);
            } catch (\Exception $exception) {
                Log::error('cant attach user to conversation : ' . $exception->getMessage());
            }
        }
    }
}
