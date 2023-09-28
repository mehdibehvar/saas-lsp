<?php

namespace App\Modules\HLMS\Entities;

use App\Core\Bookmark\Traits\HasBookmark;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Database\Factories\LessonFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property-read integer $id
 * @property integer $created_by
 * @property integer $module_id
 * @property string $name_en
 * @property string $name_fa
 * @property string $description
 * @property integer $order
 * @property boolean $is_active
 * @property boolean $is_published
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read Module $module
 * @property-read User $creator
 * @property-read Collection|Section[] $sections
 * @property-read Collection|UserSection[] $logs
 */
class Lesson extends Model
{
    use HasFactory, SoftDeletes, HasBookmark;

    protected $table = 'hlms_lessons';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'is_published' => 'boolean',
    ];

    protected static function newFactory()
    {
        return LessonFactory::new();
    }

    public static function getNextOrder($moduleId): int
    {
        /* @var self $lastItem */
        $lastItem = self::query()
            ->where('module_id', '=', $moduleId)
            ->orderByDesc('order')
            ->select('order')->first();

        return ($lastItem->order ?? 0) + 1;
    }

    public function isCompleted($logs): bool
    {
        foreach ($this->sections as $section) {
            if (! $section->isCompleted($logs)) {
                return false;
            }
        }

        return true;
    }

    public function nextSection(?Section $section): ?Section
    {
        $nextSection = $this->sections
            ->where('order', '>', $section->order ?? 0)->first();
        if ($nextSection) {
            return $nextSection;
        }
        $nextLesson = $section->lesson->module->nextLesson($section->lesson);

        return $nextLesson?->sections->first();
    }

    public function previousSection(?Section $section): ?Section
    {
        return $this->sections
            ->where('order', '<', $section->order ?? 0)
            ->orderByDesc('order')->first();
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class, 'lesson_id')
            ->orderBy('order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(UserSection::class, 'lesson_id');
    }
}
