<?php

namespace App\Core\Platform\Entities;

use App\Core\Platform\Enums\ThemeMode;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property integer $created_by
 * @property ThemeMode $mode
 * @property string $name_fa
 * @property string $name_en
 * @property string $rendered_css
 * @property object $variables
 * @property boolean $is_current
 * @property boolean $is_selectable
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $deleted_at
 *
 * @property \App\Core\User\Entities\User $creator
 */
class Theme extends Model
{
    protected $guarded = 'id';

    protected $casts = [
        'mode' => ThemeMode::class,
        'is_current' => 'boolean',
        'is_selectable' => 'boolean',
        'variables' => 'object',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
