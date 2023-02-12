<?php

namespace App\Core\Persona\Utilities;

class UserQuestionUtility
{
    // [OptionsShape(['key' => ['text' => "string"], '1' => ['text' => "option text"]])]
    public static function parseOptions(array $options): array
    {
        $data = [];

        foreach ($options as $key => $option) {
            $data[$key]['text'] = $option;
        }

        return $data;
    }
}
