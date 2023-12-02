<?php

namespace App\Modules\HLMS\Entities;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Enums\CourseStatus;
use App\Modules\HLMS\Database\Factories\CourseFactory;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Traits\HasEnrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Vite;

/**
 * @property-read integer $id
 * @property integer $created_by
 * @property string $slug
 * @property string $name_en
 * @property string $name_fa
 * @property string $description
 * @property integer $price
 * @property CourseStatus $status
 * @property boolean $is_sequential
 *
 * @property array $teachers
 * @property array $payload
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $creator
 * @property-read Collection|Module[] $modules
 * @property-read Collection|UserSection[] $logs
 */
class Course extends Model
{
    use HasFactory, SoftDeletes, HasEnrollment;

    protected $table = 'hlms_courses';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'is_sequential' => 'boolean',
        'teachers' => 'array',
        'payload' => 'array',
        'status' => CourseStatus::class,
    ];

    protected static function newFactory()
    {
        return CourseFactory::new();
    }

    public static function getForSelect(?string $searchKey = null)
    {
        return self::query()
            ->search($searchKey)
            ->pluck('name_fa', 'id')->toArray();
    }

    public static function getBySlug($slug)
    {
        return self::query()
            ->with(['modules', 'modules.lessons'])
            ->where('slug', '=', $slug)
            ->first();
    }

    public static function getCourseContent(Course $course, $currentModuleId = null, $currentLessonId = null, $currentSectionId = null)
    {
        $course->load(['modules', 'modules.lessons', 'modules.lessons.sections']);

        return WebResponse::viewRender(
            'modules.hlms.course.partials._course-content',
            compact('course', 'currentModuleId', 'currentLessonId', 'currentSectionId')
        );
    }

    public function getIconAttribute()
    {
        return $this->payload['icon_single_color'] ?? Vite::asset('resources/assets/img/hlms/default-icon.svg');
    }

    public function getTotalSectionsCount()
    {
        if (isset($this->relations['total_sections_count']) && $this->relations['total_sections_count']) {
            return $this->relations['total_sections_count'];
        }

        $this->relations['total_sections_count'] = Section::query()
            ->whereHas('lesson', function (Builder $query) {
                $query->whereHas('module', function (Builder $query) {
                    $query->where('course_id', '=', $this->id);
                });
            })->count();

        return $this->relations['total_sections_count'];
    }

    public function isCompleted($logs): bool
    {
        foreach ($this->modules as $module) {
            if (!$module->isCompleted($logs)) {
                return false;
            }
        }

        return true;
    }

    public function firstLesson(): ?Lesson
    {
        /* @var ?Module $module */
        $module = $this->modules()->first();

        return $module?->lessons()->first();
    }

    public function averageEnrollmentProgress()
    {
        $totalSections = $this->getTotalSectionsCount();
        if ($totalSections == 0) {
            return 0;
        }
        $usersStats = DB::select("SELECT COUNT(*) as count, user_id FROM `hlms_user_sections` where course_id = $this->id and completed_at is not null GROUP BY user_id");
        $countCompletedSections = array_column($usersStats, 'count');
        $countCompletedSections = array_filter($countCompletedSections);
        $averageCompletedSections = count($countCompletedSections) > 0 ? array_sum($countCompletedSections) / count($countCompletedSections) : 0;

        return ceil(($averageCompletedSections * 100) / $totalSections);
    }

    public function userProgress(int $userId)
    {
        $totalSections = $this->getTotalSectionsCount();
        if ($totalSections == 0) {
            return 0;
        }
        $completedSections = UserSection::query()
            ->where('user_id', '=', $userId)
            ->where('course_id', '=', $this->id)
            ->whereNotNull('completed_at')
            ->count();

        return $totalSections > 0 ? ceil(($completedSections * 100) / $totalSections) : 0;
    }

    public function loadUserLogs(int $userId)
    {
        $this->loadMissing([
            'logs' => function ($query) use ($userId) {
                $query->where('user_id', '=', $userId);
            }
        ]);
    }

    public function loadActiveRelations()
    {
        $this->loadMissing([
            'modules' => function ($query) {
                $query->where('is_active', '=', 1);
            },
            'modules.lessons' => function ($query) {
                $query->where('is_active', '=', 1);
            },
            'modules.lessons.sections' => function ($query) {
                $query->where('is_active', '=', 1);
            },
            'logs' => function ($query) {
                $query->where('user_id', '=', UserService::userId());
            }
        ]);
    }

    public function firstModule()
    {
        return $this->modules->where('is_active', '=', 1)
            ->sortBy('order')->first();
    }

    public function nextModule(?Module $currentModule): ?Module
    {
        return $this->modules
            ->where('order', '>', $currentModule->order ?? 0)->first();
    }

    public function previousModule(?Module $currentModule): ?Module
    {
        return $this->modules
            ->where('order', '<', $currentModule->order ?? 0)
            ->sortByDesc('order')->first();
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'course_id')
            ->orderBy('order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(UserSection::class, 'course_id');
    }

    public function scopeSearch(Builder $query, ?string $searchKey = null)
    {
        return $query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%");
        });
    }
}
