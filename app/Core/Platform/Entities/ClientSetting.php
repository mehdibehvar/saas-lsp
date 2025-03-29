<?php

namespace App\Core\Platform\Entities;

use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * @property int $id
 * @property string $key
 * @property string $value
 * @property string $creator_id
 * @property string $last_updated_id
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 */
class ClientSetting extends BaseModel
{
    use SoftDeletes;

    protected $table = 'core_client_settings';

    protected $hidden = [
        'id',
        'deleted_at',
    ];

    protected $guarded = [
      'last_updated_id',
      'creator_id',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function lastUpdater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_updater_id');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $userId = Auth::id();
            $model->creator_id = $userId;
            $model->last_updater_id = $userId;
        });

        static::updating(function ($model) {
            $model->last_updater_id = Auth::id();
        });
    }
}