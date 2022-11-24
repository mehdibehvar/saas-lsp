<?php

namespace Core\Persona\Entities;

use Core\Persona\Utilities\UserQuestionUtility;

class UserQuestionRepo
{
    public static function store(UserQuestion $question, array $data, $userId): ?UserQuestion
    {
        try {
            $question->category = $data['category'];
            $question->question = $data['question'];
            $question->is_descriptive = $data['is_descriptive'];
            $question->point = $data['point'];
            $question->options = UserQuestionUtility::parseOptions($data['options']);
            $question->save();
        } catch (Exception $e) {
            return null;
        }

        if (! $question->exists) {
            return null;
        }

        return $question;
    }
}
