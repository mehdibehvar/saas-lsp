<?php

namespace App\Modules\Messenger\Conversation\Http\Requests\Api\Microservice;

use App\Modules\Messenger\Conversation\Enums\ConversationUserPermission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConversationUserRequest extends FormRequest
{
    public function rules()
    {
        $conversation = $this->conversation;
        $validConversationUserPermissions = collect(ConversationUserPermission::cases())->pluck('value')->toArray();

        switch ($this->route()->getActionMethod()) {
            case 'attach':
                return [
                    'users' => 'required|array',
                    'users.*.id' => [
                        'required',
                        'exists:users,id',
                        Rule::unique('conversations_users', 'user_id')->where(function ($query) use ($conversation) {
                            return $query->where('conversation_id', $conversation->id);
                        }),
                    ],
                    'users.*.is_admin' => 'required|boolean',
                    'users.*.permissions.*' => [
                        'required',
                        Rule::in($validConversationUserPermissions)
                    ],
                ];
            case 'detach':
                return [
                    'users' => 'required|array',
                    'exists:users,id',
                    'users.*' => [
                        'required',
                        Rule::exists('conversations_users', 'user_id')->where(function ($query) use ($conversation) {
                            return $query->where('conversation_id', $conversation->id);
                        }),
                    ],
                ];
        }
    }
}
