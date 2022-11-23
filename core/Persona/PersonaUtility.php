<?php

namespace Core\Persona;

use Core\Attachment\Entities\Attachment;
use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Entities\ValueObjects\PersonaAnswers as PersonaAnswersValueObject;

class PersonaUtility
{
    // [AnswersShape(['questionId' => "array|string", 'questionId' => [1,2], 'questionId' => "descriptive text"])]
    public static function parsePersonaAnswers(array $answers, PersonaAnswersValueObject $personaAnswers = null): PersonaAnswersValueObject
    {
        $questions = UserQuestion::getPersonaQuestions();

        if (! $personaAnswers) {
            $personaAnswers = PersonaAnswersValueObject::getEmptyObject();
        }

        foreach ($answers as $questionId => $answer) {
            $question = $questions->where('id', '=', $questionId)->first();
            if (! $question) {
                continue;
            }

            if ($question->isDescriptive()) {
                $personaAnswers->personaAnswers[$questionId]["text"] = $answer;
                continue;
            }

            $personaAnswers->personaAnswers[$questionId]["options"] = $answer;
        }

        return $personaAnswers;
    }

    public static function storePersona(Persona $persona, array $data, $userId): Persona
    {
        try {
            $persona->name = $data['name'];
            $persona->description = $data['description'];
            $persona->is_active = $data['is_active'];

            if (($image = Attachment::new($data['image'], $persona->name, $userId)->save())) {
                $persona->attachments()->sync($image);
                $persona->image = $image->url;
            }
            // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
            $persona->persona_answers = PersonaUtility::parsePersonaAnswers($data['answers']);
            $persona->save();
        } catch (Exception $e) {
            dd('مشکلی رخ داده است، لطفا دوباره تلاش کنید.');
        }

        return $persona;
    }
}
