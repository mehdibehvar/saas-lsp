<?php

namespace App\Core\BPMS\Providers;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowExport;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Events\ManuallyCreatedTask;
use App\Core\BPMS\Events\TasksImported;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Listeners\FixCallConflict;
use App\Core\BPMS\Listeners\GenerateSmsCodeTask;
use App\Core\BPMS\Listeners\RegisterChangesTaskFollowup;
use App\Core\BPMS\Listeners\RegisterFollowupDuplicatedRequest;
use App\Core\BPMS\Listeners\RegisterFollowupOfManualCreatedTask;
use App\Core\BPMS\Listeners\RegisterTaskPaymentInfo;
use App\Core\BPMS\Listeners\UpdateNextFollowupDateAfterDuplicatedRequest;
use App\Core\BPMS\Listeners\UpdateStateTaskDuplicateRequest;
use App\Core\BPMS\Observers\FollowupObserver;
use App\Core\BPMS\Observers\TaskObserver;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\BPMS\Policies\WorkflowExportPolicy;
use App\Core\ShortLink\Listeners\CreateShortLink;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\Support\Events\TopicCreated;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TopicCreated::class        => [CreateShortLink::class],
        TaskUpdated::class         => [RegisterChangesTaskFollowup::class],
        SalesFlowCompleted::class  => [RegisterTaskPaymentInfo::class],
        DuplicateTaskRequested::class => [
            RegisterFollowupDuplicatedRequest::class,
            UpdateStateTaskDuplicateRequest::class,
            UpdateNextFollowupDateAfterDuplicatedRequest::class
        ],
        ManuallyCreatedTask::class => [RegisterFollowupOfManualCreatedTask::class],
        TasksImported::class => [FixCallConflict::class],
        NewSmsCodeReceived::class  => [
            GenerateSmsCodeTask::class,
        ],
    ];

    protected $observers = [
        Followup::class => [FollowupObserver::class],
        Task::class     => [TaskObserver::class],
        WorkflowExport::class => WorkflowExportPolicy::class,
    ];
}
