<?php

namespace App\Core\Platform\Entities;

use App\Core\Platform\Database\Factories\ThemeFactory;
use App\Core\Platform\Enums\ThemeMode;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property integer $created_by
 * @property ThemeMode $mode
 * @property int $version
 * @property string $name_fa
 * @property string $name_en
 * @property string $rendered_css
 * @property object $variables
 * @property boolean $is_current
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $deleted_at
 *
 * @property \App\Core\User\Entities\User $creator
 */
class Theme extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'core_themes';

    protected $guarded = 'id';

    protected $casts = [
        'mode' => ThemeMode::class,
        'is_current' => 'boolean',
        'variables' => 'object',
    ];

    protected static function newFactory()
    {
        return ThemeFactory::new();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
