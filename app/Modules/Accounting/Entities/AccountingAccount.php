<?php

namespace App\Modules\Accounting\Entities;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Enums\AccountRelatedEntity;
use Illuminate\Database\Eloquent\Collection;
use App\Models\BaseModel;
use App\Modules\Accounting\Enums\AccountType;
use App\Modules\Accounting\Enums\AccountSide;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property int $created_by
 * @property string $code
 * @property string $title
 * @property boolean $editable
 * @property int $parent_id
 * @property string $description
 * @property AccountType $type
 * @property AccountRelatedEntity $account_related_entity
 * @property AccountSide $side
 *
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property User $creator
 * @property self $parent
 * @property Collection|self[] $child
 * @property Collection|self[] $children
 */
class AccountingAccount extends BaseModel
{
    protected $table = 'accounting_accounts';

    protected $casts = [
        'type' => AccountType::class,
        'side' => AccountSide::class,
        'account_related_entity' => AccountRelatedEntity::class,
        'editable' => 'boolean',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function newCode(Collection $accountCodes)
    {
        // TODO: optimize query
        $latestNode = $accountCodes
            ->where('parent_id', '=', $this->id)
            ->sortByDesc('code')
            ->first();
        if ($latestNode) {
            return ++$latestNode->code;
        }

        return $this->code.'01';
    }

    public static function findByTitle(string $title): ?self
    {
        return self::query()
            ->where('title', '=', $title)
            ->first();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function child(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('code', 'ASC');
    }

    public function children(): HasMany
    {
        return $this->child()->with('children');
    }
}
