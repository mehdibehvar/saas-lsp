<?php

namespace App\Core\Platform\Quickbar\Entities;

use App\Core\Platform\Icon\Entities\Icon;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property integer $id
 * @property integer $user_id
 * @property integer $icon_class
 * @property string $title
 * @property string $url
 * @property integer $order
 * @property boolean $is_active
 * @property boolean $is_global
 * @property boolean $is_external
 * @property boolean $is_custom_link
 *
 * @property Illuminate\Support\Carbon $created_at
 * @property Illuminate\Support\Carbon $updated_at
 *
 * @property User $user
 * @property Icon $icon
 */
class QuickbarLink extends Model
{
    protected $table = 'platform_quickbar_links';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'is_global' => 'boolean',
        'is_external' => 'boolean',
        'is_custom_link' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function icon(): BelongsTo
    {
        return $this->belongsTo(Icon::class, 'icon_class');
    }
}
