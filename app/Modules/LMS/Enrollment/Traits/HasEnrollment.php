<?php

namespace App\Modules\LMS\Enrollment\Traits;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property-read Collection|Enrollment[] $enrollments
 */
trait HasEnrollment
{
    public function enrollments(): MorphMany
    {
        return $this->morphMany(Enrollment::class, 'entity');
    }

    public function haveAlreadyEnrolled(User $user): bool
    {
        return $this->enrollments()
            ->whereNull('refunded_at')
            ->where('user_id', $user->getKey())
            ->where('entity_id', $this->getKey())
            ->where('entity_type', $this->getMorphClass())
            ->exists();
    }
}
