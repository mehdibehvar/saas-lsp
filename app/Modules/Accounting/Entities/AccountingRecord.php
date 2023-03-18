<?php

namespace App\Modules\Accounting\Entities;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\Accounting\Enums\AccountRecordStatus;
use App\Modules\Accounting\Enums\AccountRecordType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property integer $from_id
 * @property integer $to_id
 * @property integer $coding_id
 * @property integer $payment_id
 * @property integer $parent_id
 *
 * @property integer $entity_id
 * @property string $entity_type
 *
 * @property integer $amount
 * @property AccountRecordType $type
 * @property AccountRecordStatus $status
 * @property string $description
 *
 * @property \Illuminate\Support\Carbon $refunded_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read Model $entity
 * @property-read AccountingCoding $coding
 * @property-read Payment $payment
 * @property-read AccountingRecord $parent
 * @property-read User $form
 * @property-read User $to
 */
class AccountingRecord extends Model
{
    use SoftDeletes;

    protected $casts = [
        'status' => AccountRecordStatus::class,
        'type' => AccountRecordType::class,
    ];

    protected $dates = ['refunded_at'];

    public function coding(): BelongsTo
    {
        return $this->belongsTo(AccountingCoding::class, 'coding_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function from(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_id');
    }

    public function to(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }
}
