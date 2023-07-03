<?php

namespace App\Modules\HLMS\Entities;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Enums\CourseStatus;
use App\Modules\HLMS\Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $created_by
 * @property string $slug
 * @property string $name_en
 * @property string $name_fa
 * @property string $description
 * @property array $teachers
 * @property integer $price
 * @property CourseStatus $status
 * @property boolean $is_sequential
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read User $creator
 * @property-read Collection|Module[] $modules
 * @property-read Collection|Subscription[] $subscriptions
 * @property-read Collection|UserSection[] $userSections
 */
class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hlms_courses';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'is_sequential' => 'boolean',
        'teachers' => 'array',
        'status' => CourseStatus::class,
    ];

    protected static function newFactory()
    {
        return CourseFactory::new();
    }

    public static function getForSelect()
    {
        return self::query()->pluck('name_fa', 'id')->toArray();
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

    public function isCompleted($logs): bool
    {
        foreach ($this->modules as $module) {
            if (!$module->isCompleted($logs)) {
                return false;
            }
        }

        return true;
    }

    public function getRouteKeyName()
    {
        return request()->routeIs(['hlms.show', 'hlms.completedSection', 'hlms.toShow', 'hlms.completed']) ? 'slug' : 'id';
    }

    public function isUserSubscribe(int $userId)
    {
        return in_array($userId, $this->activeSubscriptions()->pluck('user_id')->toArray());
    }

    public function loadActiveRelations()
    {
        $this->loadMissing([
                                 'modules' => function($query) {
                                     $query->where('is_active', '=', 1);
                                 },
                                 'modules.lessons' => function($query) {
                                     $query->where('is_active', '=', 1);
                                 },
                                 'modules.lessons.sections' => function($query) {
                                     $query->where('is_active', '=', 1);
                                 },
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

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'course_id');
    }

    public function activeSubscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'course_id')
            ->where('is_active', '=', 1)
            ->where(function (Builder $query) {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', now());
            });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function userSections(): HasMany
    {
        return $this->hasMany(UserSection::class, 'course_id')
            ->where('user_id', '=', UserService::userId());
    }
}
