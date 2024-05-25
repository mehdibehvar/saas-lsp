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

namespace App\Core\Providers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Events\ManuallyCreatedTask;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Listeners\RegisterChangesTaskFollowup;
use App\Core\BPMS\Listeners\RegisterFollowupDuplicatedRequest;
use App\Core\BPMS\Listeners\RegisterFollowupOfManualCreatedTask;
use App\Core\BPMS\Listeners\RegisterTaskPaymentInfo;
use App\Core\BPMS\Listeners\UpdateStateTaskDuplicateRequest;
use App\Core\BPMS\Listeners\UpdateNextFollowupDateAfterDuplicatedRequest;
use App\Core\BPMS\Observers\FollowupObserver;
use App\Core\BPMS\Observers\TaskObserver;
use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Observers\BrandObserver;
use App\Core\Comment\Events\RateIsGiven;
use App\Core\Comment\Listeners\ApplyRateToEntityType;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Events\AnswerCorrected;
use App\Core\Quiz\Events\AnswerStored;
use App\Core\Quiz\Listeners\UpdateAnswersheet;
use App\Core\Quiz\Observers\AnswerObserver;
use App\Core\Quiz\Observers\QuestionObserver;
use App\Core\ShortLink\Listeners\CreateShortLink;
use App\Core\ShortLink\Listeners\ForceUpdateShortLink;
use App\Core\ShortLink\Listeners\UpdateShortLink;
use App\Core\User\Entities\User;
use App\Core\User\Observers\UserObserver;
use App\Modules\CMS\Events\HookDownloads\HookDownloadCreated;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookUpdated;
use App\Modules\CMS\Events\Posts\PostCreated;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\CMS\Listeners\CreateHookFileCache;
use App\Modules\CMS\Listeners\CreateShortLinkForHookFile;
use App\Modules\CMS\Listeners\SendDownloadHookFile;
use App\Modules\CMS\Listeners\UpdateHookFileCache;
use App\Modules\HLMS\Events\CourseCreated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\Support\Events\TopicCreated;
use App\Providers\EventServiceProvider;

class CoreEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        AnswerCorrected::class     => [UpdateAnswersheet::class],
        AnswerStored::class        => [UpdateAnswersheet::class],
        RateIsGiven::class         => [ApplyRateToEntityType::class],
        TaskUpdated::class         => [RegisterChangesTaskFollowup::class],
        PostCreated::class         => [CreateShortLink::class],
        PostUpdated::class         => [CreateShortLink::class, UpdateShortLink::class],
        ProductCreated::class      => [CreateShortLink::class],
        ProductUpdated::class      => [CreateShortLink::class, UpdateShortLink::class],
        CourseCreated::class       => [CreateShortLink::class],
        CourseUpdated::class       => [CreateShortLink::class, UpdateShortLink::class],
        TopicCreated::class        => [CreateShortLink::class],
        SalesFlowCompleted::class  => [RegisterTaskPaymentInfo::class],
        HookCreated::class         => [CreateShortLink::class, CreateShortLinkForHookFile::class, CreateHookFileCache::class],
        HookUpdated::class         => [ForceUpdateShortLink::class, CreateShortLinkForHookFile::class, UpdateHookFileCache::class],
        HookDownloadCreated::class => [SendDownloadHookFile::class],
        DuplicateTaskRequested::class => [
            RegisterFollowupDuplicatedRequest::class,
            UpdateStateTaskDuplicateRequest::class,
            UpdateNextFollowupDateAfterDuplicatedRequest::class
        ],
        ManuallyCreatedTask::class => [RegisterFollowupOfManualCreatedTask::class],
    ];

    protected $observers = [
        User::class     => [UserObserver::class],
        Answer::class   => [AnswerObserver::class],
        Question::class => [QuestionObserver::class],
        Followup::class => [FollowupObserver::class],
        Task::class     => [TaskObserver::class],
        Brand::class    => [BrandObserver::class],
    ];
}
