<?php

namespace App\Core\BPMS\Services\FollowupManager;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class FollowupManager
{
    private Collection $followups;
    private Collection $coupons;
    private Collection $enrollments;
    private array $relatedTasks;
    private static bool $booted = false;

    public function __construct(
        private readonly Task $task
    )
    {
        $this->bootIfNotBooted();
    }

    protected function bootIfNotBooted(): void
    {
        if (self::$booted) {
            return;
        }

        self::$booted = true;
        $this
            ->loadRelatedTasks()
            ->loadFollowups()
            ->loadCoupons()
            ->loadEnrollments();
    }

    protected function loadFollowups(): self
    {
        $this->followups = Followup::query()
            ->with(['task', 'task.workflow', 'task.entity', 'creator', 'currentState'])
            ->whereIn('task_id', $this->relatedTasks)
            ->orderByDesc('created_at')
            ->get();

        return $this;
    }

    protected function loadCoupons(): self
    {
        $this->coupons = Coupon::query()
            ->with(['creator'])
            ->where('owner_type', '=', $this->task->getMorphClass())
            ->whereIn('owner_id', $this->relatedTasks)
            ->orderByDesc('created_at')
            ->get();

        return $this;
    }

    protected function loadEnrollments(): self
    {
        $this->enrollments = Enrollment::query()
            ->with(['entity', 'user'])
            ->where(function (Builder $query) {
                $query->where('user_id', '=', $this->task->user_id)
                    ->orWhereHas('user', function (Builder $query) {
                        $query
                            ->where(function (Builder $query) {
                                $query
                                    ->when(!is_null($this->task->mobile), function (Builder $query) {
                                        $query->orWhere('mobile', '=', $this->task->mobile);
                                    })
                                    ->when(!is_null($this->task->email), function (Builder $query) {
                                        $query->orWhere('email', '=', $this->task->email);
                                    });
                            });
                    });
            })
            ->orderByDesc('created_at')
            ->get();

        $this->enrollments->each(function ($enrollment) {
            $enrollment->isEnrollment = true;
        });

        return $this;
    }

    protected function loadRelatedTasks(): self
    {
        $this->relatedTasks = Task::relatedTask($this->task->user_id, $this->task->mobile, $this->task->email)
            ->pluck('id')
            ->toArray();

        return $this;
    }

    public function followups(): Collection
    {
        return $this->followups;
    }

    public function coupons(): Collection
    {
        return $this->coupons;
    }

    public function enrollments(): Collection
    {
        return $this->enrollments;
    }

    public function taskFollowups(): Collection
    {
        $taskFollowups = $this->followups()
            ->where('task_id', '=', $this->task->id)
            ->toBase();
        $taskEnrollments = $this->enrollments()
            ->where('entity_type', '=', $this->task->entity_type)
            ->where('entity_id', '=', $this->task->entity_id)
            ->toBase();

        return $taskFollowups
            ->merge($taskEnrollments)
            ->sortByDesc('created_at');
    }

    public function allUserFollowups(): Collection
    {
        $followups = $this->followups()->toBase();
        $enrollments = $this->enrollments()->toBase();

        return $followups
            ->merge($enrollments)
            ->sortByDesc('created_at');
    }

    public function taskNotices(): Collection
    {
        return $this->followups()
            ->where('task_id', '=', $this->task->id)
            ->where('type', '=', FollowupType::Notice);
    }

    public function taskCoupons(): Collection
    {
        return $this->coupons()->where('owner_id', '=', $this->task->id);
    }

    public function lastFollowupTask(): ?Followup
    {
        return $this->followups()->where('task_id', '=', $this->task->id)->first();
    }
}
