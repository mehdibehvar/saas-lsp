<?php

namespace Core\Persona\Utilities;

class UserQuestionUtility
{
    // [OptionsShape(['int' => "string", '1' => "option text"])]
    public static function parseOptions(array $options): array
    {
        $data = [];

        foreach ($options as $key => $option) {
            $data[$key]['text'] = $option;
        }

        return $data;
    }
}
