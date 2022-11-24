<?php

namespace Core\Persona\Entities;

use Core\Attachment\Entities\Attachment;
use Core\Persona\Utilities\PersonaUtility;

class PersonaRepo
{
    public static function store(Persona $persona, array $data, $userId): ?Persona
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
            return null;
        }

        if (! $persona->exists) {
            return null;
        }

        return $persona;
    }
}
