<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\HLMS\Entities;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\HasMediaDecorator;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\HLMS\Database\Factories\CourseFactory;
use App\Modules\HLMS\Enums\CourseStatus;
use App\Modules\LMS\Enrollment\Traits\HasEnrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Vite;

/**
 * @property int                      $id
 * @property int                      $created_by
 * @property string                   $slug
 * @property string                   $name_en
 * @property string                   $name_fa
 * @property string                   $description
 * @property int                      $price
 * @property CourseStatus             $status
 * @property bool                     $is_sequential
 * @property array                    $teachers
 * @property array                    $payload
 * @property Carbon                   $created_at
 * @property Carbon                   $updated_at
 * @property User                     $creator
 * @property Collection|Module[]      $modules
 * @property Collection|UserSection[] $logs
 *
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Course extends BaseModel implements HasCoreMedia
{
    use HasEnrollment;
    use HasFactory;
    use SoftDeletes;
    use InteractsWithCoreMedia;
    use HasMediaDecorator;

    protected $table = 'hlms_courses';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active'     => 'boolean',
        'is_sequential' => 'boolean',
        'teachers'      => 'array',
        'payload'       => 'array',
        'status'        => CourseStatus::class,
    ];

    public function getAppendMedia(): array
    {
        return [
            'icon_single_color',
            'icon_multi_color',
            'banner',
            'catalogue'
        ];
    }

    public static function getForSelect(?string $searchKey = null)
    {
        return self::query()
            ->search($searchKey)
            ->pluck('name_fa', 'id')->toArray()
        ;
    }

    public static function getBySlug($slug)
    {
        return self::query()
            ->with(['modules', 'modules.lessons'])
            ->where('slug', '=', $slug)
            ->first()
        ;
    }

    public static function getCourseContent(self $course, $currentModuleId = null, $currentLessonId = null, $currentSectionId = null)
    {
        $course->load(['modules', 'modules.lessons', 'modules.lessons.sections']);

        return WebResponse::viewRender(
            'modules.hlms.course.partials._course-content',
            compact('course', 'currentModuleId', 'currentLessonId', 'currentSectionId')
        );
    }

    public function getTotalSectionsCount()
    {
        if (isset($this->relations['total_sections_count']) && $this->relations['total_sections_count']) {
            return $this->relations['total_sections_count'];
        }

        $this->relations['total_sections_count'] = Section::query()
            ->whereHas('lesson', function (Builder $query): void {
                $query->whereHas('module', function (Builder $query): void {
                    $query->where('course_id', '=', $this->id);
                });
            })->count()
        ;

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
        /** @var null|Module $module */
        $module = $this->modules()->first();

        return $module?->lessons()->first();
    }

    public function averageEnrollmentProgress()
    {
        $totalSections = $this->getTotalSectionsCount();
        if (0 === $totalSections) {
            return 0;
        }
        $usersStats               = DB::select("SELECT COUNT(*) as count, user_id FROM `hlms_user_sections` where course_id = {$this->id} and completed_at is not null GROUP BY user_id");
        $countCompletedSections   = array_column($usersStats, 'count');
        $countCompletedSections   = array_filter($countCompletedSections);
        $averageCompletedSections = \count($countCompletedSections) > 0 ? array_sum($countCompletedSections) / \count($countCompletedSections) : 0;

        return ceil(($averageCompletedSections * 100) / $totalSections);
    }

    public function userProgress(int $userId)
    {
        $totalSections = $this->getTotalSectionsCount();
        if (0 === $totalSections) {
            return 0;
        }
        $completedSections = UserSection::query()
            ->where('user_id', '=', $userId)
            ->where('course_id', '=', $this->id)
            ->whereNotNull('completed_at')
            ->count()
        ;

        return $totalSections > 0 ? ceil(($completedSections * 100) / $totalSections) : 0;
    }

    public function loadUserLogs(int $userId): void
    {
        $this->loadMissing([
            'logs' => static function ($query) use ($userId): void {
                $query->where('user_id', '=', $userId);
            },
        ]);
    }

    public function loadActiveRelations(): void
    {
        $this->loadMissing([
            'modules' => static function ($query): void {
                $query->where('is_active', '=', 1);
            },
            'modules.lessons' => static function ($query): void {
                $query->where('is_active', '=', 1);
            },
            'modules.lessons.sections' => static function ($query): void {
                $query->where('is_active', '=', 1);
            },
            'logs' => function ($query) {
                $query->where('user_id', '=', Auth::id());
            }
        ]);
    }

    public function firstModule()
    {
        return $this->modules->where('is_active', '=', 1)
            ->sortBy('order')->first()
        ;
    }

    public function nextModule(?Module $currentModule): ?Module
    {
        return $this->modules
            ->where('order', '>', $currentModule->order ?? 0)->first()
        ;
    }

    public function previousModule(?Module $currentModule): ?Module
    {
        return $this->modules
            ->where('order', '<', $currentModule->order ?? 0)
            ->sortByDesc('order')->first()
        ;
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'course_id')
            ->orderBy('order')
        ;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(UserSection::class, 'course_id');
    }

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false)
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query
            ->where(static function (Builder $query) use ($searchKey, $inClient): void {
                $query
                    ->when(!$inClient, static function (Builder $query) use ($searchKey): void {
                        $query->where('id', '=', $searchKey);
                    })
                    ->orWhere('slug', 'LIKE', "%{$searchKey}%")
                    ->orWhere('name_en', 'LIKE', "%{$searchKey}%")
                    ->orWhere('name_fa', 'LIKE', "%{$searchKey}%")
                ;
            })
        ;
    }

    public function getIconSingleColorAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::ICON, MediaTransformTypeEnum::IMAGE);
    }

    public function getIconMultiColorAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::ICON_MULTIPLE_COLOR, MediaTransformTypeEnum::IMAGE);
    }

    public function getBannerAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::BANNER, MediaTransformTypeEnum::IMAGE);
    }

    public function getCatalogueAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::DOCUMENT);
    }

    protected static function newFactory()
    {
        return CourseFactory::new();
    }
}
