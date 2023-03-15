<?php

namespace App\Modules\SalesFlow\Paymant\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property int $cart_id
 * @property int $gateway_id
 * @property int $amount
 * @property string $authority
 * @property string $card_number
 * @property string $ref_id
 * @property int $error_code
 * @property int $status
 * @property string $description
 * @property int $verified_by
 * @property string $ip
 *
 * @property \Illuminate\Support\Carbon $verified_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property Cart $cart
 * @property PaymentGateway $gateway
 */
class Payment extends Model
{
    protected $guarded = ['id'];

    protected $dates = ['verified_at'];
}
