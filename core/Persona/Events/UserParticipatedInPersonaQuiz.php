<?php

namespace Core\Persona\Events;

use Modules\User\Entities\User;
use Modules\User\Entities\ValueObjects\UserAnswers;

class UserParticipatedInPersonaQuiz
{
    public function __construct(public User $user)
    {
    }
}
