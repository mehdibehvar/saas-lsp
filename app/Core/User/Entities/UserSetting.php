<?php

namespace App\Core\User\Entities;

use App\Core\User\Enums\UsermetaType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property int $user_id
 * @property string $meta_key
 * @property string $meta_value
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $user
 */
class UserSetting extends Model
{
    protected $table = 'user_metas';

    protected $guarded = ['id'];

    protected $hidden = ['type'];

    protected $attributes = [
        'type' => UsermetaType::Settings
    ];

    // Set default where condition for type column.
    public function newQuery(){
        return parent::newQuery()
            ->where('type', '=', UsermetaType::Settings);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
