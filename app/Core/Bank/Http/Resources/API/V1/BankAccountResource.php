<?php

namespace App\Core\Bank\Http\Resources\API\V1;

use App\Core\Location\Http\Resources\API\V1\CountryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class BankAccountResource extends JsonResource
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
            'country' => CountryResource::make($this->whenLoaded('country')),
            'bank' => BankResource::make($this->whenLoaded('bank')),
            'owner_name' => $this->owner_name,
            'card_number' => $this->card_number,
            'sheba_number' => $this->sheba_number,
            'account_number' => $this->account_number,
            'iban' => $this->iban,
            'status' => $this->status,
        ];
    }
}
