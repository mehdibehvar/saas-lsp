<?php

namespace App\Core\Providers;

use App\Core\Attachment\Policies\AttachmentPolicy;
use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Policies\EventPolicy;
use App\Core\Notification\Entities\NotificationMessage;
use App\Core\Notification\Policies\NotificationMessagePolicy;
use App\Core\Persona\Policies\PersonaPolicy;
use App\Core\Persona\Policies\UserQuestionPolicy;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Persona\Entities\Persona;
use App\Core\Persona\Entities\UserQuestion;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\Platform\Icon\Policies\IconPolicy;
use App\Core\Platform\Quickbar\Policies\QuickbarLinkPolicy;
use App\Core\Platform\Policies\ThemePolicy;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Policies\QuizPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class CorePoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Persona::class => PersonaPolicy::class,
        UserQuestion::class => UserQuestionPolicy::class,
        Attachment::class => AttachmentPolicy::class,
        Event::class => EventPolicy::class,
        NotificationMessage::class => NotificationMessagePolicy::class,
        Theme::class => ThemePolicy::class,
        Quiz::class => QuizPolicy::class,
        Icon::class => IconPolicy::class,
        QuickbarLink::class => QuickbarLinkPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
