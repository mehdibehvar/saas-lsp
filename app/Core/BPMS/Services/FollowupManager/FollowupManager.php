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

namespace App\Core\BPMS\Services\FollowupManager;

use App\Core\BPMS\Criteria\RelatedTaskCriteria;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Http\Transformers\FollowupTransformer;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Eloquent\Collection as EnrollmentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FollowupManager
{
    private Collection $followups;

    private Collection $coupons;

    private Collection $enrollments;

    private array $relatedTasks;

    private static bool $booted = false;

    public function __construct(
        private readonly Task $task,
        private readonly TaskRepository $taskRepository,
    ) {
        $this->bootIfNotBooted();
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
            ->toBase()
        ;
        $taskFollowups   = FollowupTransformer::collection(request(), $taskFollowups);
        $taskEnrollments = $this->enrollments()
            ->where('entity_type', '=', $this->task->entity_type)
            ->where('entity_id', '=', $this->task->entity_id)
            ->toBase()
        ;

        return $taskFollowups
            ->merge($taskEnrollments)
            ->sortByDesc('created_at')
        ;
    }

    public function allUserFollowups(): Collection
    {
        $followups   = $this->followups()->toBase();
        $followups   = FollowupTransformer::collection(request(), $followups);
        $enrollments = $this->enrollments()->toBase();

        return $followups
            ->merge($enrollments)
            ->sortByDesc('created_at')
        ;
    }

    public function taskNotices(): Collection
    {
        $notices = $this->followups()
            ->where('task_id', '=', $this->task->id)
            ->where('type', '=', FollowupType::Notice)
        ;

        return FollowupTransformer::collection(request(), $notices);
    }

    public function taskCoupons(): Collection
    {
        return $this->coupons()->where('owner_id', '=', $this->task->id);
    }

    public function lastFollowupTask(): ?Followup
    {
        return $this->followups()
            ->where('task_id', '=', $this->task->id)
            ->first()
        ;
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
            ->loadEnrollments()
        ;
    }

    protected function loadFollowups(): self
    {
        $this->followups = Followup::query()
            ->with(['task', 'task.workflow', 'task.entity', 'creator', 'creator.media', 'currentState'])
            ->whereIn('task_id', $this->relatedTasks)
            ->orderByDesc('created_at')
            ->get()
        ;

        return $this;
    }

    protected function loadCoupons(): self
    {
        $this->coupons = Coupon::query()
            ->with(['creator'])
            ->where('owner_type', '=', $this->task->getMorphClass())
            ->whereIn('owner_id', $this->relatedTasks)
            ->orderByDesc('created_at')
            ->get()
        ;

        return $this;
    }

    protected function loadEnrollments(): self
    {
        $enrollmentsTable = (new Enrollment())->getTable();
        $lmsProductItemTable = (new ProductItem())->getTable();
        $lmsProductTable = (new Product())->getTable();
        $usersTable = (new User())->getTable();
        $userId = $this->findUserId();

        if ($userId === null) {
            $this->enrollments = new EnrollmentCollection();

            return $this;
        }

        $this->enrollments = Enrollment::query()
            ->select("{$enrollmentsTable}.*")
            ->with(['user', 'user.media', 'entity', 'entity.media'])
            ->leftJoin($lmsProductItemTable, function ($join) use ($enrollmentsTable, $lmsProductItemTable) {
                $join->on("{$enrollmentsTable}.entity_type", '=', DB::raw("'{$lmsProductItemTable}'"))
                    ->on("{$enrollmentsTable}.entity_id", '=', "{$lmsProductItemTable}.id")
                    ->whereNull("{$lmsProductItemTable}.deleted_at");
            })
            ->leftJoin($lmsProductTable, function ($join) use ($enrollmentsTable, $lmsProductItemTable, $lmsProductTable) {
                $join->on("{$enrollmentsTable}.entity_type", '=', DB::raw("'{$lmsProductTable}'"))
                    ->on("{$enrollmentsTable}.entity_id", '=', "{$lmsProductTable}.id")
                    ->whereNull("{$lmsProductTable}.deleted_at");
            })
            ->leftJoin($usersTable, function ($join) use ($enrollmentsTable, $lmsProductItemTable, $usersTable) {
                $join->on("{$enrollmentsTable}.user_id", '=', 'users.id')
                    ->whereNull("{$usersTable}.deleted_at");
            })
            ->where(function ($query) use ($enrollmentsTable, $lmsProductItemTable, $lmsProductTable) {
                $query->where("{$enrollmentsTable}.entity_type", $lmsProductItemTable)
                    ->whereNotNull("{$lmsProductItemTable}.id")
                    ->orWhere(function ($query) use ($enrollmentsTable, $lmsProductTable) {
                        $query->where("{$enrollmentsTable}.entity_type", $lmsProductTable)
                            ->whereNotNull("$lmsProductTable.id");
                    });
            })
            ->where("{$enrollmentsTable}.user_id", '=', $userId)
            ->whereNull("{$enrollmentsTable}.deleted_at")
            ->orderByDesc("{$enrollmentsTable}.created_at")
            ->get()
        ;

        $this->enrollments->each(static function ($enrollment): void {
            $enrollment->isEnrollment = true;
        });

        return $this;
    }

    protected function loadRelatedTasks(): self
    {
        $this->relatedTasks = $this->taskRepository
            ->pushCriteria(new RelatedTaskCriteria($this->task->user_id, $this->task->mobile, $this->task->email))
            ->pluck('id')
            ->toArray();

        return $this;
    }

    private function findUserId(): ?int
    {
        $userId = $this->task->user_id;
        if (null !== $userId) {
            return $userId;
        }

        return TaskUtility::findUser(
            $this->task->mobile,
            $this->task->email
        )?->id;
    }
}
