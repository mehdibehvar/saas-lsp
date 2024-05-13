<?php

namespace App\Core\Platform\Http\Resources\API\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'key' => $this->key,
            'value' => $this->type->isJson() ? json_decode($this->value, true) : $this->value
        ];
    }
}
