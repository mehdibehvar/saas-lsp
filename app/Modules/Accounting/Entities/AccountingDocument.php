<?php

namespace App\Modules\Accounting\Entities;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Enums\DocumentType;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property integer $doc_id
 * @property integer $parent_id
 * @property integer $payment_id
 * @property integer $user_id
 * @property integer $created_by
 * @property integer $sum_amount
 * @property boolean $is_temporary
 *
 * @property integer $entity_id
 * @property string $entity_type
 *
 * @property DocumentType $type
 * @property string $description1
 * @property string $description2
 *
 * @property \Illuminate\Support\Carbon $paid_at
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read Model $entity
 * @property-read Payment $payment
 * @property-read AccountingRecord $parent
 * @property-read User $user
 * @property-read \Illuminate\Database\Eloquent\Collection $children
 * @property-read \Illuminate\Database\Eloquent\Collection $records
 */
class AccountingDocument extends Model
{
    use SoftDeletes;

    protected $casts = [
        'type' => DocumentType::class,
        'is_temporary' => 'boolean',
    ];

    protected $dates = ['paid_at'];

    public static function getForSelect()
    {
        return self::query()->select(['doc_id', 'id', 'description1'])->get()->toArray();
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function records(): HasMany
    {
        return $this->hasMany(AccountingRecord::class, 'document_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function sumCreditorAmountRecords()
    {
        return $this->records->sum('creditor_amount');
    }

    public function sumDebtorAmountRecords()
    {
        return $this->records->sum('debtor_amount');
    }

    public function balanceAmount()
    {
        return $this->sumCreditorAmountRecords() - $this->sumDebtorAmountRecords();
    }
}
