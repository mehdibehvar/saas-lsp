<?php

namespace App\Modules\HLMS\Traits;

use App\Modules\HLMS\Entities\Course;
use Illuminate\Database\Eloquent\Builder;

trait HasHlmsCourse
{
    public function hlmsCourses()
    {
        if (isset($this->relations['hlmsCourses']) && $this->relations['hlmsCourses']) {
            return $this->relations['hlmsCourses'];
        }

        $this->relations['hlmsCourses'] = Course::query()
            ->whereHas('subscriptions', function (Builder $query) {
                $query->where('user_id', '=', $this->id);
            })->get();

        return $this->relations['hlmsCourses'];
    }
}
