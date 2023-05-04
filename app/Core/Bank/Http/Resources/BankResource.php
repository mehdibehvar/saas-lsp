<?php

namespace App\Core\Bank\Http\Resources;

use App\Core\Bank\Http\Resources\API\V1\Arrayable;
use Illuminate\Http\Resources\Json\JsonResource;

class BankResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'text' => $this->bank_name,
        ];
    }
}
