<?php

namespace App\Modules\Support\Services\Notification\Handlers;

use App\Modules\Support\Services\Notification\Contracts\BaseHandler;

class OtherReplied extends BaseHandler
{
    protected string $keyOption = 'other_reply';

    public function send(): bool
    {
        if (
            !$this->options->exists() ||
            $this->options->empty('send_to_owner')
        ) {
            return false;
        }

        $this->sendNotification($this->topic->creator);
        return true;
    }
}
