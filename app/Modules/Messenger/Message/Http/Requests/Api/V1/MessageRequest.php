<?php

namespace App\Modules\Messenger\Message\Http\Requests\Api\V1;

use App\Modules\Messenger\Message\Enums\MessageType;
use App\Modules\Messenger\Message\Rules\SafeCaption;
use App\Modules\Messenger\Message\Rules\SafeParentId;
use App\Modules\Messenger\Message\Rules\SafeQuestionId;
use App\Modules\Messenger\Message\Rules\SafeTextContent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MessageRequest extends FormRequest
{
    public function rules()
    {
        $validMessageTypes = collect(MessageType::cases())->pluck('value')->toArray();
        return [
            'parent_id' => [
                'bail',
                'nullable',
                new SafeParentId($this->route('conversation_id')),
            ],
            'question_id' => [
                'bail',
                'nullable',
                new SafeQuestionId($this->route('conversation_id')),
            ],
            'forwarded_id' => [
                'bail',
                'nullable',
                'exists:messages,id'
            ],
            'type' => [
                'required',
                Rule::in($validMessageTypes)
            ],
            'content' => [
                'required',
                new SafeTextContent($this->type),
            ],
            'caption' => [
                'nullable',
                'string',
                new SafeCaption($this->type),
            ],
        ];
    }
}
