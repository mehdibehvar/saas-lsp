<?php

namespace App\Core\Platform\Entities;

use App\Core\Platform\Database\Factories\ThemeFactory;
use App\Core\Platform\Enums\ThemeMode;
use App\Core\User\Entities\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
 * @property Carbon $created_at
 * @property Carbon $deleted_at
 *
 * @property User $creator
 */
class Theme extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'core_themes';

    protected $guarded = ['id'];

    protected $casts = [
        'mode' => ThemeMode::class,
        'is_current' => 'boolean',
        'variables' => 'object',
    ];

    protected static function newFactory()
    {
        return ThemeFactory::new();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
