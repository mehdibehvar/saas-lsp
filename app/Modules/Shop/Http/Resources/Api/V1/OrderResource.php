<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Shop\Http\Resources\Api\V1;

use App\Core\User\Http\Resources\Api\V1\UserResource;
use App\Modules\SalesFlow\Cart\Http\Resources\API\V1\CartScreenResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                   => $this->id,
            'user_id'              => $this->user_id,
            'cart_id'              => $this->cart_id,
            'code'                 => $this->code,
            'status'               => $this->status,
            'status_logs'          => $this->status_logs,
            'pay_amount'           => (int) $this->pay_amount,
            'pay_amount_for_human' => number_format((int) $this->pay_amount) . ' تومان',
            'address'              => $this->address,
            'payment_status'       => [
                'key'   => $this->payment_status,
                'value' => $this->payment_status->toPersian(),
            ],
            'payload' => $this->payload,
            'cart'    => CartScreenResource::make($this->whenLoaded('cart')),
            'user'    => UserResource::make($this->whenLoaded('user')),
        ];
    }
}
