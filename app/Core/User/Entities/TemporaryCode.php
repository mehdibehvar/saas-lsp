<?php

namespace App\Core\User\Entities;

use App\Core\User\Enums\TemporaryCodeTypes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $code
 * @property TemporaryCodeTypes $type
 * @property string $value
 *
 * @property Carbon $expires_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read ?User $user
 */
class TemporaryCode extends Model
{
    protected $guarded = ['id'];

    protected $dates = ['expires_at'];

    protected $casts = ['type' => TemporaryCodeTypes::class];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
