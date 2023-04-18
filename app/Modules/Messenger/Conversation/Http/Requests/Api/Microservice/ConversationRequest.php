<?php

namespace App\Modules\Messenger\Conversation\Http\Requests\Api\Microservice;

use App\Modules\Messenger\Conversation\Enums\ConversationType;
use App\Modules\Messenger\Conversation\Enums\ConversationUserPermission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConversationRequest extends FormRequest
{
    public function rules()
    {
        $validConversationTypes = collect(ConversationType::cases())->pluck('value')->toArray();
        $validConversationUserPermissions = collect(ConversationUserPermission::cases())->pluck('value')->toArray();

        switch ($this->route()->getActionMethod()) {
            case 'store':
                return [
                    'name' => 'required|string|max:100',
                    'type' => ['required', Rule::in($validConversationTypes)],
                    'image' => 'nullable|string',
                    'product_id' => 'nullable|integer',
                    'creator_id' => 'required|exists:users,id',
                    'expired_at' => 'nullable|date_format:Y-m-d H:i:s',
                    'users' => 'nullable|array',
                    'users.*.id' => 'required|exists:users,id',
                    'users.*.is_admin' => 'required|boolean',
                    'users.*.permissions' => 'nullable|array',
                    'users.*.permissions.*' => [
                        'required',
                        Rule::in($validConversationUserPermissions),
                    ],
                ];
            case 'update':
                return [
                    'name' => 'required|string|max:100',
                    'image' => 'nullable|string',
                    'product_id' => 'nullable|integer',
                    'expired_at' => 'nullable|date_format:Y-m-d H:i:s',
                ];
        }
    }
}
