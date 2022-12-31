<?php

namespace App\Core\Providers;

use App\Core\Attachment\Policies\AttachmentPolicy;
use App\Core\Persona\Policies\PersonaPolicy;
use App\Core\Persona\Policies\UserQuestionPolicy;
use Core\Attachment\Entities\Attachment;
use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class CorePoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Persona::class => PersonaPolicy::class,
        UserQuestion::class => UserQuestionPolicy::class,
        Attachment::class => AttachmentPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
