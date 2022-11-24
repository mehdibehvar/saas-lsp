<?php

namespace Core\Persona\Listeners;

use Core\Persona\Events\UserParticipatedInPersonaQuiz;
use Illuminate\Contracts\Queue\ShouldQueue;

class ComputingMatchPercent implements ShouldQueue
{
    public function handle(UserParticipatedInPersonaQuiz $event)
    {
        // TODO: Computing match percent
    }
}
