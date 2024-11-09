<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Quiz\Http\Transformers\V3\Admin;

use App\Core\Quiz\Entities\Answer;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class AnswerTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'question',
        'user',
        'quiz',
        'answersheet',
        'logs',
    ];

    public function includeQuestion(Answer $answer): Item
    {
        $question = $answer->question;

        return $this->item($question, new QuestionTransformer($this->request), 'question');
    }

    public function includeUser(Answer $answer): Item
    {
        $user = $answer->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeQuiz(Answer $answer): Item
    {
        $quiz = $answer->quiz;

        return $this->item($quiz, new QuizTransformer($this->request), 'quiz');
    }

    public function includeAnswersheet(Answer $answer): Item
    {
        $answersheet = $answer->answersheet;

        return $this->item($answersheet, new AnswersheetTransformer($this->request), 'answersheet');
    }
}
