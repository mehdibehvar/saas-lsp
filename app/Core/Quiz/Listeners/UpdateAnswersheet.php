<?php

namespace App\Core\Quiz\Listeners;

use App\Core\Quiz\Services\AnswersheetService;

class UpdateAnswersheet
{
    public function handle($event)
    {
        $answersheet = $event->answer->answersheet;
        $corrector = null;
        if (property_exists($event, 'corrector')) {
            $corrector = $event->corrector;
        }

        resolve(AnswersheetService::class)->update($answersheet, $corrector);
    }
}
