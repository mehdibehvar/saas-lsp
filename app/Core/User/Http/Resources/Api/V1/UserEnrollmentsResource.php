<?php

namespace App\Core\User\Http\Resources\Api\V1;

use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use Illuminate\Http\Resources\Json\JsonResource;

class UserEnrollmentsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'hash' => $this->hash,
            'type' => $this->type,
            'user_id' => $this->user_id,
            'entity_type' => $this->entity_type,
            'entity_id' => $this->entity_id,
            'organization_id' => $this->organization_id,
            'description' => $this->description,
            'pay_amount' => $this->pay_amount,
            'cart_id' => $this->cart_id,
            'access_percent' => $this->access_percent,
            'progress_percent' => $this->progress_percent,
            'payload' => $this->payload,
            'is_active' => $this->is_active,
            'expiration_date' => $this->expiration_date,
            'support_expiration_date' => $this->support_expiration_date,
            'refunded_at' => $this->refunded_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'product' => (new UserProductResource($this->product)),
        ];
    }
}
