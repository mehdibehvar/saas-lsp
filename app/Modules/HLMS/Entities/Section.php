<?php

namespace App\Modules\HLMS\Entities;

use App\Modules\HLMS\Database\Factories\SectionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $lesson_id
 * @property integer $exam_id
 * @property string $name_en
 * @property string $name_fa
 * @property string $content
 * @property array $video
 * @property boolean $is_active
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read Lesson $lesson
 */
class Section extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hlms_sections';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'video' => 'array',
    ];

    protected static function newFactory()
    {
        return SectionFactory::new();
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }
}
