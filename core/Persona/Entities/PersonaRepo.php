<?php

namespace Core\Persona\Entities;

use Core\Attachment\Entities\Attachment;
use Core\Persona\Utilities\PersonaUtility;

class PersonaRepo
{
    public static function store(Persona $persona, array $data, $userId): ?Persona
    {
        try {

        } catch (Exception $e) {
            return null;
        }

        if (! $persona->exists) {
            return null;
        }

        return $persona;
    }
}
