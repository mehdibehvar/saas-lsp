<?php

namespace App\Modules\HLMS\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Subscription;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Database\Eloquent\Builder;

class EnrollmentFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Enrollment::query()
            ->where('entity_type', '=', 'hlms_courses')
            ->with(['user', 'entity']);
    }

    public function search(?string $searchKey): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhereHas('user', function (Builder $query) use ($searchKey) {
                    $query->where('mobile', 'like', "%$searchKey%")
                        ->orWhere('email', 'like', "%$searchKey%")
                        ->orWhere('display_name', 'like', "%$searchKey%")
                        ->orWhere('real_name', 'like', "%$searchKey%");
                });
        });

        return $this;
    }

    public function course(?string $courseId): static
    {
        $this->query->when($courseId, function (Builder $query) use ($courseId) {
            $query->whereHas('entity', function (Builder $query) use ($courseId) {
                $query->where('id', '=', $courseId)
                    ->where('entity_type', '=', 'hlms_courses');
            });
        });

        return $this;
    }

    public function latest(): static
    {
        $this->query->latest();

        return $this;
    }
}
