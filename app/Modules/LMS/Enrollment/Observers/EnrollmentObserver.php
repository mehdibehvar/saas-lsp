<?php

namespace App\Modules\LMS\Enrollment\Observers;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Events\CourseCompleted;

class EnrollmentObserver
{
    public function saved(Enrollment $enrollment): void
    {
        if ($this->hasProgressReachedCompletion($enrollment)) {
            event(new CourseCompleted($enrollment, $enrollment->user));
        }
    }

    private function hasProgressReachedCompletion(Enrollment $enrollment): bool
    {
        return $enrollment->isDirty('progress_percent')
            && ((int) $enrollment->progress_percent) === 100;
    }
}
