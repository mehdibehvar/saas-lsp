<?php

namespace App\Modules\Accounting\Entities;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Enums\AccountGroups;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property integer $creator_id
 * @property AccountGroups $account_group
 * @property integer $account_id
 * @property string $account_name
 *
 * @property User $creator
 */
class AccountingCoding extends Model
{
    use SoftDeletes;

    protected $table = 'accounting_coding';

    protected $casts = ['account_group' => AccountGroups::class];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
