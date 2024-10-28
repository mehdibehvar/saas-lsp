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

namespace App\Core\Quiz\Enums;

use App\Core\Quiz\Services\Types\AnswerContract;
use App\Core\Quiz\Services\Types\DescriptiveAnswer;
use App\Core\Quiz\Services\Types\FileAnswer;
use App\Core\Quiz\Services\Types\LikertAnswer;
use App\Core\Quiz\Services\Types\MultiChoiceAnswer;
use App\Core\Quiz\Services\Types\RepositoryAnswer;

enum QuestionType: string
{
    case MultiChoice = 'multi_choice';
    case Descriptive = 'descriptive';
    case Likert      = 'likert';
    case Repository  = 'repository';
    case File        = 'file';

    public static function items(QuizType $quizType): array
    {
        return match ($quizType) {
            QuizType::Hybrid      => self::cases(),
            QuizType::Descriptive => [self::Repository, self::File, self::Descriptive],
            QuizType::MultiChoice => [self::MultiChoice, self::Likert],
        };
    }

    public function needToBeCorrection()
    {
        return \in_array($this, [self::File, self::Descriptive, self::Repository], true);
    }

    public function isMultiChoice()
    {
        return self::MultiChoice === $this;
    }

    public function isDescriptive()
    {
        return self::Descriptive === $this;
    }

    public function isLikert()
    {
        return self::Likert === $this;
    }

    public function isRepository()
    {
        return self::Repository === $this;
    }

    public function isFile()
    {
        return self::File === $this;
    }

    public function toPersian()
    {
        return match ($this) {
            self::MultiChoice => 'چند گزینه ای',
            self::Descriptive => 'تشریحی',
            self::Likert      => 'طیفی',
            self::Repository  => 'مخزن کد (گیت)',
            self::File        => 'فایل',
        };
    }

    public function toIcon()
    {
        return match ($this) {
            self::MultiChoice => 'si-list-unordered-3',
            self::Descriptive => 'si-comment-2-text',
            self::Likert      => 'si-star',
            self::Repository  => 'si-git',
            self::File        => 'si-file-download',
        };
    }

    public function getAnswerStrategy(): AnswerContract
    {
        $strategy = match ($this) {
            self::Descriptive => DescriptiveAnswer::class,
            self::File        => FileAnswer::class,
            self::Repository  => RepositoryAnswer::class,
            self::MultiChoice => MultiChoiceAnswer::class,
            self::Likert      => LikertAnswer::class,
        };

        return resolve($strategy);
    }
}
