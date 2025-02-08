<?php

namespace App\Core\Notify\Http\Requests\V3\Admin;

use App\Core\Notify\Enums\NotificationChannel;
use App\Http\Requests\BaseRequest;

class PredefinedMessageUpdateRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'entity_type' => 'nullable|string|tableName',
            'entity_id' => 'nullable|integer',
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

    public function attributes(): array
    {
        return [
            'body' => 'متن پیام',
            'channels' => 'کانال‌های اطلاع رسانی',
        ];
    }
}
