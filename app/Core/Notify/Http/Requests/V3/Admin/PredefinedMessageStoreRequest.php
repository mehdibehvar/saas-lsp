<?php

namespace App\Core\Notify\Http\Requests\V3\Admin;

use App\Core\Notify\Enums\NotificationChannel;
use App\Http\Requests\BaseRequest;

class PredefinedMessageStoreRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'entity_type' => 'required|string|tableName',
            'entity_id' => 'required|integer',
            'title' => 'required|string',
            'body' => 'required|string',
            'channels' => 'required|array',
            'channels.*' => [
                'string',
                'in:'.implode(
                    ',',
                    array_column(NotificationChannel::cases(), 'value')
                )
            ],
        ];
    }
}
