<?php

namespace App\Modules\HLMS\Entities;

use App\Modules\HLMS\Database\Factories\LessonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $module_id
 * @property string $name_en
 * @property string $name_fa
 * @property string $description
 * @property integer $order
 * @property boolean $is_active
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read Module $module
 * @property-read \Illuminate\Database\Eloquent\Collection $sections
 */
class Lesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hlms_lessons';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function newFactory()
    {
        return LessonFactory::new();
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class, 'lesson_id');
    }
}
