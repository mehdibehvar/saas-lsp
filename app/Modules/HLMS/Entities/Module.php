<?php

namespace App\Modules\HLMS\Entities;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Database\Factories\ModuleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read integer $id
 * @property integer $created_by
 * @property integer $course_id
 * @property string $name_en
 * @property string $name_fa
 * @property string $description
 * @property integer $order
 * @property boolean $is_active
 * @property array $payload
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read Course $course
 * @property-read User $creator
 * @property-read Collection|Lesson[] $lessons
 * @property-read Collection|UserSection[] $logs
 */
class Module extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hlms_modules';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'payload' => 'array',
    ];

    public static function getNextOrder($course_id): int
    {
        /** @var self $lastItem */
        $lastItem = self::query()
            ->where('course_id', '=', $course_id)
            ->orderByDesc('order')
            ->select('order')->first();

        return ($lastItem->order ?? 0) + 1;
    }

    protected static function newFactory()
    {
        return ModuleFactory::new();
    }

    public function getTotalSectionsCount()
    {
        if (isset($this->relations['total_sections_count']) && $this->relations['total_sections_count']) {
            return $this->relations['total_sections_count'];
        }

        $this->relations['total_sections_count'] = Section::query()
            ->whereHas('lesson', function (Builder $query) {
                $query->where('module_id', $this->id);
            })->count();

        return $this->relations['total_sections_count'];
    }

    public function userProgress(int $userId)
    {
        $totalSections = $this->getTotalSectionsCount();
        if ($totalSections == 0) {
            return 0;
        }
        $completedSections = UserSection::query()
            ->where('user_id', '=', $userId)
            ->where('module_id', '=', $this->id)
            ->whereNotNull('completed_at')
            ->count();

        return $totalSections > 0 ? ceil(($completedSections * 100) / $totalSections) : 0;
    }

    public function isCompleted($logs): bool
    {
        foreach ($this->lessons as $lesson) {
            if (! $lesson->isCompleted($logs)) {
                return false;
            }
        }

        return true;
    }

    public function firstLesson()
    {
        return $this->lessons->where('is_active', '=', 1)
            ->sortBy('order')->first();
    }

    public function nextLesson(?Lesson $lesson): ?Lesson
    {
        $nextLesson = $this->lessons
            ->where('order', '>', $lesson->order ?? 0)->first();
        if ($nextLesson) {
            return $nextLesson;
        }
        $nextModule = $lesson->module->course->nextModule($lesson->module);

        return $nextModule?->lessons->first();
    }

    public function previousLesson(?Lesson $lesson): ?Lesson
    {
        return $this->lessons
            ->where('order', '<', $lesson->order ?? 0)
            ->sortByDesc('order')->first();
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'module_id')
            ->orderBy('order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(UserSection::class, 'module_id');
    }
}
