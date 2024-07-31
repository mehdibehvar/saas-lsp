<?php

namespace App\Modules\HLMS\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Quiz\Traits\HasQuiz;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Database\Factories\SectionFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $created_by
 * @property integer $lesson_id
 * @property string $name_en
 * @property string $name_fa
 * @property string $content
 * @property integer $order
 * @property array $video
 * @property boolean $is_active
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read Lesson $lesson
 * @property-read User $creator
 * @property-read Collection|UserSection[] $userSections
 */
class Section extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use SoftDeletes;
    use HasQuiz;
    use HasAttachment;
    use InteractsWithCoreMedia;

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

    public static function getNextOrder($lessonId): int
    {
        /** @var self $lastItem */
        $lastItem = self::query()
            ->where('lesson_id', '=', $lessonId)
            ->orderByDesc('order')
            ->select('order')->first();

        return ($lastItem->order ?? 0) + 1;
    }

    public function isCompleted($logs): bool
    {
        /** @var UserSection $sectionLog*/
        $sectionLog = $logs->where('section_id', '=', $this->id)->first();

        return $sectionLog && $sectionLog->completed_at;
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function userSections(): HasMany
    {
        return $this->hasMany(UserSection::class, 'section_id');
    }
}
