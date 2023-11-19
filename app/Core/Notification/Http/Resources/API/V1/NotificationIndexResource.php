<?php

namespace App\Core\Notification\Http\Resources\API\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationIndexResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->data['title'] ?? '',
            'message' => $this->data['content'][0] ?? '',
            'is_read' => (bool) $this->read_at,
            'created_at' => $this->created_at
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }
}
