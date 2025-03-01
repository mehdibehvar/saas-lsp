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

namespace App\Core\Quiz\Exceptions;

use App\Exceptions\TechnicalException;

class QuizExceptions extends TechnicalException
{
    private const QUESTION_NOT_FOUND = 'سوال مورد نظر پیدا نشد.';

    private const INVALID_WORD_COUNT = 'تعداد کلمات وارد شده کمتر از حدمجاز است و باید بیشتر از %s کلمه باشد.';

    private const INVALID_REPOSITORY_HOST = 'سرویس دهنده غیر مجاز.';

    private const INVALID_FILE_DATA = 'ابتدا فایل را آپلود کنید.';

    private const INVALID_FILE_SIZE = 'اندازه فایل ارسال شده باید بین %s کیلوبایت تا %s کیلوبایت باشد.';

    private const INVALID_FILE_TYPE = 'فرمت فایل ارسال شده باید یکی از فرمت‌های %s باشد.';

    private const INVALID_CHOICE_OPTION = 'گزینه انتخاب شده بین گزینه‌ها وجود ندارد.';

    private const QUIZ_DURATION_IS_PAST = 'مدت زمان پاسخگویی شما به کوئیز به پایان رسیده است.';

    private const INVALID_LIKERT_RANGE = 'امتیاز داده شده اشتباه است.';

    private const ANSWERSHEET_NOT_IN_PROGRESS = 'امکان ثبت پاسخ وجود ندارد.';

    private const QUIZ_ALREADY_ANSWERED = 'شما قبلا به این سوال پاسخ داده‌اید.';

    public static function questionNotFound()
    {
        return new self(self::QUESTION_NOT_FOUND);
    }

    public static function invalidWordCount(int $wordCount)
    {
        return new self(sprintf(self::INVALID_WORD_COUNT, $wordCount));
    }

    public static function invalidRepositoryHost()
    {
        return new self(self::INVALID_REPOSITORY_HOST);
    }

    public static function invalidFileData()
    {
        return new self(self::INVALID_FILE_DATA);
    }

    public static function invalidFileSize(int $minSize, int $maxSize)
    {
        return new self(sprintf(self::INVALID_FILE_SIZE, $minSize, $maxSize));
    }

    public static function invalidFileType(array $fileFormats)
    {
        return new self(sprintf(self::INVALID_FILE_TYPE, implode(' , ', $fileFormats)));
    }

    public static function invalidChoiceOption()
    {
        return new self(self::INVALID_CHOICE_OPTION);
    }

    public static function quizDurationIsPast()
    {
        return new self(self::QUIZ_DURATION_IS_PAST);
    }

    public static function invalidLikertRange()
    {
        return new self(self::INVALID_LIKERT_RANGE);
    }

    public static function answersheetNotInProgress()
    {
        return new self(self::ANSWERSHEET_NOT_IN_PROGRESS);
    }

    public static function quizAlreadyAnswered()
    {
        return new self(self::QUIZ_ALREADY_ANSWERED);
    }
}
