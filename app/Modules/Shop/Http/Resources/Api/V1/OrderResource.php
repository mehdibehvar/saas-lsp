<?php

namespace App\Modules\Shop\Http\Resources\Api\V1;

use App\Core\Attribute\Http\Resources\Api\V1\ProductPropertyAttribute;
use App\Core\GalleryImage\Http\Resources\Api\V1\GalleryImageResource;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Resources\Api\V1\UserResource;
use App\Modules\SalesFlow\Cart\Http\Resources\API\V1\CartScreenResource;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\Shop\Enums\OrderPaymentStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'user_id'=> $this->user_id,
            'cart_id'=> $this->cart_id,
            'code'=> $this->code,
            'status'=> $this->status,
            'status_logs'=> $this->status_logs,
            'pay_amount'=> (int) $this->pay_amount,
            'pay_amount_for_human'=> number_format((int) $this->pay_amount). " تومان",
            'address'=> $this->address,
            'payment_status'=> [
                'key'=> $this->payment_status,
                'value'=> $this->payment_status->toPersian(),
            ],
            'payload'=> $this->payload,
            'cart'=> CartScreenResource::make($this->whenLoaded('cart')),
            'user'=> UserResource::make($this->whenLoaded('user'))
        ];
    }

}
