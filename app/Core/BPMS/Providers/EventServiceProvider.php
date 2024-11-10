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

namespace App\Core\BPMS\Providers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\ManualBulkAction;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Events\DedicatedOwnerAssigned;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Events\ManuallyCreatedTask;
use App\Core\BPMS\Events\TasksImported;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Listeners\DedicatedOwnerRedistributor;
use App\Core\BPMS\Listeners\FixCallConflict;
use App\Core\BPMS\Listeners\RegisterChangesTaskFollowup;
use App\Core\BPMS\Listeners\RegisterFollowupDuplicatedRequest;
use App\Core\BPMS\Listeners\RegisterFollowupOfManualCreatedTask;
use App\Core\BPMS\Listeners\RegisterTaskPaymentInfo;
use App\Core\BPMS\Listeners\UpdateNextFollowupDateAfterDuplicatedRequest;
use App\Core\BPMS\Listeners\UpdateStateTaskDuplicateRequest;
use App\Core\BPMS\Observers\FollowupObserver;
use App\Core\BPMS\Observers\TaskObserver;
use App\Core\BPMS\Policies\ManualBulkActionPolicy;
use App\Core\ShortLink\Listeners\CreateShortLink;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\Support\Events\TopicCreated;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TopicCreated::class           => [CreateShortLink::class],
        TaskUpdated::class            => [RegisterChangesTaskFollowup::class],
        SalesFlowCompleted::class     => [RegisterTaskPaymentInfo::class],
        DuplicateTaskRequested::class => [
            RegisterFollowupDuplicatedRequest::class,
            UpdateStateTaskDuplicateRequest::class,
            UpdateNextFollowupDateAfterDuplicatedRequest::class,
        ],
        ManuallyCreatedTask::class    => [RegisterFollowupOfManualCreatedTask::class],
        TasksImported::class          => [FixCallConflict::class],
        DedicatedOwnerAssigned::class => [DedicatedOwnerRedistributor::class],
    ];

    protected $observers = [
        Followup::class         => [FollowupObserver::class],
        Task::class             => [TaskObserver::class],
        ManualBulkAction::class => ManualBulkActionPolicy::class,
    ];
}
