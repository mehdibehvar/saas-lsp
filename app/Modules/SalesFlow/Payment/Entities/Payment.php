<?php

namespace App\Modules\SalesFlow\Payment\Entities;

use App\Modules\SalesFlow\Payment\Exceptions\Business\PaymentException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property int $cart_id
 * @property int $gateway_id
 * @property int $transaction_id
 * @property int $amount
 * @property string $authority
 * @property string $card_number
 * @property string $ref_id
 * @property string $error_message
 * @property PaymentStatus $status
 * @property string $description
 * @property int $verified_by
 * @property string $ip
 *
 * @property \Illuminate\Support\Carbon $verified_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property Cart $cart
 * @property Gateway $gateway
 */
class Payment extends Model
{
    protected $table = 'salesflow_payments';

    protected $guarded = ['id'];

    protected $casts = ['status' => PaymentStatus::class];

    protected $dates = ['verified_at'];

    public static function init(Cart $cart, Gateway $gateway, $ip)
    {
        return self::query()
            ->firstOrCreate(
                [
                    'cart_id' => $cart->id,
                    'gateway_id' => $gateway->id,
                    'amount' => $cart->final_price,
                    'status' => PaymentStatus::UNPAID->value,
                ],
                ['ip' => $ip]
            );
    }

    /**
     * @throws PaymentException
     */
    public function paid()
    {
        if ($this->status->isPaid()) {
            PaymentException::paymentCannotBePaid();
        }

        $this->status = PaymentStatus::PAID;

        return $this;
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function gateway(): BelongsTo
    {
        return $this->belongsTo(Gateway::class, 'gateway_id');
    }
}
