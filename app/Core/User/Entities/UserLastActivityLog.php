<?php

namespace App\Core\User\Entities;

use Carbon\Carbon;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property int $user_id
 * @property int $token_id
 * @property string $user_agent
 * @property string $ip
 * @property string $app_version
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 */
class UserLastActivityLog extends BaseModel
{
    protected $table = 'user_last_activity_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'user_agent' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
