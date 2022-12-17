<?php

namespace App\Core\Providers;

use App\Core\Persona\Policies\PersonaPolicies;
use App\Core\Persona\Policies\UserQuestionPolicies;
use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class CorePoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Persona::class => PersonaPolicies::class,
        UserQuestion::class => UserQuestionPolicies::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
