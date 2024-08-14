<?php

declare(strict_types=1);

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

use App\Core\Announcement\Entities\Announcement;
use App\Core\Announcement\Policies\AnnouncementPolicy;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Policies\AttachmentPolicy;
use App\Core\BPMS\Entities\WorkflowExport;
use App\Core\BPMS\Policies\WorkflowExportPolicy;
use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Policies\MediaPolicy;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Policies\FollowupPolicy;
use App\Core\BPMS\Policies\StatePolicy;
use App\Core\BPMS\Policies\TaskPolicy;
use App\Core\BPMS\Policies\WorkflowPolicy;
use App\Core\Media\Entities\Media;
use App\Core\Notify\Entities\LaravelNotification;
use App\Core\Notify\Entities\MassNotification;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Policies\MassNotificationPolicy;
use App\Core\Notify\Policies\EventNotificationPolicy;
use App\Core\Persona\Entities\Persona;
use App\Core\Persona\Policies\PersonaPolicy;
use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Policies\EventPolicy;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\Platform\Icon\Policies\IconPolicy;
use App\Core\Platform\Policies\ThemePolicy;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\Platform\Quickbar\Policies\QuickbarLinkPolicy;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Policies\AnswerPolicy;
use App\Core\Quiz\Policies\AnswersheetPolicy;
use App\Core\Quiz\Policies\QuestionPolicy;
use App\Core\Quiz\Policies\QuizPolicy;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Policies\ShortLinkPolicy;
use App\Core\User\Entities\User;
use App\Core\User\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class CorePoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        User::class => UserPolicy::class,
        Persona::class => PersonaPolicy::class,
        Attachment::class => AttachmentPolicy::class,
        Event::class => EventPolicy::class,
        EventNotification::class => EventNotificationPolicy::class,
        MassNotification::class => MassNotificationPolicy::class,
        Announcement::class => AnnouncementPolicy::class,
        Theme::class => ThemePolicy::class,
        Quiz::class => QuizPolicy::class,
        Question::class => QuestionPolicy::class,
        Answer::class => AnswerPolicy::class,
        Icon::class => IconPolicy::class,
        QuickbarLink::class => QuickbarLinkPolicy::class,
        Workflow::class => WorkflowPolicy::class,
        Task::class => TaskPolicy::class,
        Followup::class => FollowupPolicy::class,
        WorkflowState::class => StatePolicy::class,
        ShortLink::class => ShortLinkPolicy::class,
        MediaEntityContract::class => MediaPolicy::class,
        WorkflowExport::class => WorkflowExportPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
