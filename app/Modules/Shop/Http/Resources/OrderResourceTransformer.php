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

namespace App\Modules\Shop\Http\Resources;

use App\Core\Location\Utilities\Address;
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\SalesFlow\Cart\Http\Resources\CartResourceTransformer;

class OrderResourceTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id'                     => $this->id,
            'status'                 => $this->status,
            'payment_status'         => $this->payment_status,
            'shipment_method'        => $this->shipment_method,
            'code'                   => $this->code,
            'pay_amount'             => $this->pay_amount,
            'shipment_tracking_code' => $this->shipment_tracking_code,
            'current_status_id'      => $this->current_status_id,
            'status_logs'            => $this->status_logs,
            'address'                => $this->address ? Address::toString($this->address) : '-',
            'address_id'             => $this->address ? $this->address['id'] : null,
            'user'                   => $this->user,
            'payload'                => $this->payload,
            'payment'                => $this->payment,
            'cart'                   => CartResourceTransformer::make($this->request, $this->cart),
            'logs'                   => OrderLogResourceTransformer::collection($this->request, $this->logs),
        ];
    }
}
