<?php

namespace App\Modules\HLMS\Http\Filters\Front;

use App\Core\Bookmark\Entities\Bookmark;
use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use Illuminate\Database\Eloquent\Builder;

class BookmarkCourseFilter extends EntityFilter
{
    public function __construct(Course $course)
    {
        $courseLessonIds = Lesson::query()
            ->whereHas('module', function (Builder $query) use ($course) {
                $query->where('course_id', '=', $course->id);
            })->pluck('id')->toArray();

        $this->query = Bookmark::query()
            ->where('entity_type', '=', 'hlms_lessons')
            ->whereIn('entity_id', $courseLessonIds)
            ->where('user_id', '=', UserService::userId());
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('note', 'LIKE', "%$searchKey%")
                ->orWhereHas('entity', function (Builder $query) use ($searchKey) {
                    $query->where('name_fa', 'LIKE', "%$searchKey%");
                });
        });

        return $this;
    }
}
