<?php

namespace App\Modules\Transaction\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property integer $creator_id
 * @property integer $account_group
 * @property integer $account_id
 *
 * @property User $creator
 */
class AccountingCoding extends Model
{
    protected $table = 'accounting_coding';

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
