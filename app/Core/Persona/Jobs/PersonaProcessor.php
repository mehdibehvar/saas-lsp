<?php

namespace App\Core\Persona\Jobs;

use App\Core\Persona\Entities\Persona;
use App\Core\Persona\Utilities\PersonaUtility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Core\User\Entities\User;

// TODO: Need test.
class PersonaProcessor
{
    use Dispatchable;

    public function handle(): void
    {
        $personas = Persona::query()
            ->where('is_active', '=', 1)
            ->get();

        $usersNeedProcess = User::query()
            ->whereNotNull('user_answer')
            ->where(function (Builder $query) {
                $query->whereNull('persona_match')
                    ->orWhere('user_answer->persona->updated_at', '>', 'persona_match->mbti->matched_at');
            })
            ->get();

        foreach ($usersNeedProcess as $user) {
            $userAnswers = $user->user_answer->personaAnswers ?? null;
            if (! $userAnswers) {
                continue;
            }
            foreach ($personas as $persona) {
                $personaAnswers = $personas->persona_answers->personaAnswers;
                $matchPercent = PersonaUtility::calculateMatchPercent($userAnswers, $personaAnswers);
                PersonaUtility::updatePersonaMatch($user, $matchPercent, $persona->id);
            }
        }
    }
}
