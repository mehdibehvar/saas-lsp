<?php

namespace App\Modules\Messenger\Message\Rules;

use App\Modules\Messenger\Message\Entities\Message;
use Illuminate\Contracts\Validation\Rule;

class SafeParentId implements Rule
{
    public string $conversationId;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(string $conversationId)
    {
        $this->conversationId = $conversationId;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return Message::whereConversationId($this->conversationId)
            ->whereId($value)
            ->exists();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'parent_id is invalid';
    }
}
