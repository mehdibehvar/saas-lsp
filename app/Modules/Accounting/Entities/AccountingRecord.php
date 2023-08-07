<?php

namespace App\Modules\Accounting\Entities;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Enums\AccountRelatedEntity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property integer $document_id
 * @property integer $account_id
 * @property string $entity_type
 * @property integer $entity_id
 * @property integer $user_id
 * @property integer $creditor_amount
 * @property integer $debtor_amount
 * @property integer $row_order
 * @property string $description
 *
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $user
 * @property-read Model $entity
 * @property-read AccountingDocument $document
 * @property-read AccountingAccount $account
 */
class AccountingRecord extends Model
{
    use SoftDeletes;

    protected $casts = ['related_entity' => AccountRelatedEntity::class];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(AccountingDocument::class, 'document_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(AccountingAccount::class, 'account_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }
}
