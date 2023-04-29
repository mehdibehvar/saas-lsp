<?php

namespace App\Modules\Messenger\Message\Rules;

use App\Modules\Messenger\Message\Enums\MessageType;
use Illuminate\Contracts\Validation\Rule;

class SafeCaption implements Rule
{
    public string $type;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(string $type)
    {
        $this->type = $type;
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
        return ! ($this->type == MessageType::Text->value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'type is text, you can\'t sent caption';
    }
}
