<?php

namespace App\Core\BPMS\Http\Requests;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Http\Requests\BaseRequest;

class FollowupSendMessageRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'channel' => [
                'required',
                'string',
                'in:'. implode(
                    ',',
                    array_column(FollowupChannel::cases(), 'value')
                ),
            ],
            'content' => 'required|string',
        ];
    }
}
