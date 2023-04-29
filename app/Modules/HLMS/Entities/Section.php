<?php

namespace App\Modules\HLMS\Entities;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Database\Factories\SectionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $created_by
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
 * @property-read User $creator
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
