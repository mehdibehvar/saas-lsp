<?php

namespace App\Modules\SalesFlow\Payment\Entities;

use App\Core\BPMS\Entities\Task;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\SalesFlow\Payment\Enums\PaymentErrorCode;
use App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice;
use App\Modules\SalesFlow\Payment\Exceptions\Business\PaymentException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * @property-read int $id
 * @property int $cart_id
 * @property int $gateway_id
 * @property int $transaction_id
 * @property int $amount
 * @property string $params
 * @property string $card_number
 * @property string $ref_id
 * @property string $error_message
 * @property string $error_code
 * @property PaymentStatus $status
 * @property PaymentSourceDevice $source_device
 * @property string $description
 * @property int $verified_by
 * @property string $ip
 * @property string $redirect_url
 * @property Carbon $verified_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property Cart $cart
 * @property Gateway $gateway
 * @property Collection<AccountingDocument> $documents
 * @property Collection<Task> $tasks
 */
class Payment extends Model
{
    protected $table = 'salesflow_payments';

    protected $guarded = ['id'];

    protected $casts = [
        'status' => PaymentStatus::class,
        'source_device' => PaymentSourceDevice::class,
        'error_code' => PaymentErrorCode::class,
        'params' => 'array'
    ];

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

    public function documents(): HasMany
    {
        return $this->hasMany(AccountingDocument::class, 'payment_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'payment_id');
    }

    public function documentRecordCount(): int
    {
        if ($this->documents->count() < 0) {
            return 0;
        }

        $records = 0;
        foreach ($this->documents as $document) {
            $records += $document->records->count();
        }

        return $records;
    }
}
