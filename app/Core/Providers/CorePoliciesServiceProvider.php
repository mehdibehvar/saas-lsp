<?php

namespace App\Core\Providers;

use App\Core\Announcement\Entities\Announcement;
use App\Core\Announcement\Policies\AnnouncementPolicy;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Policies\AttachmentPolicy;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Policies\FollowupPolicy;
use App\Core\BPMS\Policies\StatePolicy;
use App\Core\BPMS\Policies\TaskPolicy;
use App\Core\BPMS\Policies\WorkflowPolicy;
use App\Core\Notification\Entities\LaravelNotification;
use App\Core\Notification\Entities\NotificationMessage;
use App\Core\Notification\Policies\NotificationInstantPolicy;
use App\Core\Notification\Policies\NotificationMessagePolicy;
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
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Policies\AnswerPolicy;
use App\Core\Quiz\Policies\QuestionPolicy;
use App\Core\Quiz\Policies\QuizPolicy;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Policies\ShortLinkPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class CorePoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Persona::class => PersonaPolicy::class,
        Attachment::class => AttachmentPolicy::class,
        Event::class => EventPolicy::class,
        NotificationMessage::class => NotificationMessagePolicy::class,
        LaravelNotification::class => NotificationInstantPolicy::class,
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
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
