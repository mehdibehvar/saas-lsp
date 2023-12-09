<?php

namespace App\Modules\Accounting\Entities;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Enums\DocumentType;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Carbon\Carbon;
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
 * @property Carbon $paid_at
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read Model $entity
 * @property-read Payment $payment
 * @property-read self $parent
 * @property-read User $user
 * @property-read HasMany $children
 * @property-read HasMany $records
 */
class AccountingDocument extends Model
{
    use SoftDeletes;

    protected $casts = [
        'type' => DocumentType::class,
        'is_temporary' => 'boolean',
    ];

    protected $dates = ['paid_at'];

    public static function newDocId()
    {
        return rand(10000, 99999);
    }

    public static function new(
        CartItem $item, User $user, DocumentType $type, int|float $amount,
        ?string $description1 = null, ?string $description2 = null
    ): self
    {
        $payment = $item->cart->successPayment();

        $document = new self();
        $document->doc_id = AccountingDocument::newDocId();
        $document->user_id = $user->id;
        $document->entity_type = $item->entity->getMorphClass();
        $document->entity_id = $item->entity->getKey();
        $document->payment_id = $payment->id;
        $document->sum_amount = $amount;
        $document->type = $type;
        $document->paid_at = $payment->verified_at;
        $document->description1 = $description1;
        $document->description2 = $description2;
        $document->created_at = $payment->verified_at;
        $document->updated_at = $payment->verified_at;
        $document->save();

        return $document;
    }

    public function newRecord(
        int $accountId,
        int $creditorAmount,
        int $debtorAmount,
        ?Carbon $paymentAt = null,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $description = null,
    )
    {
        $record = new AccountingRecord();
        $record->document_id = $this->id;
        $record->account_id = $accountId;
        $record->entity_type = $entityType;
        $record->entity_id = $entityId;
        $record->row_order = $this->relations['documentOrder'] ?? 1;
        $record->creditor_amount = $creditorAmount;
        $record->debtor_amount = $debtorAmount;
        $record->description = $description;
        $record->created_at = $paymentAt ?? now();
        $record->updated_at = $paymentAt ?? now();
        $record->save();

        $this->relations['documentOrder'] = isset($this->relations['documentOrder'])
            ? $this->relations['documentOrder'] + 1 : 2;

        return $this;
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
