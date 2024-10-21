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

use App\Core\General\Contracts\Exceptions\TechnicalException;

class QuizExceptions extends TechnicalException
{
    private const QUESTION_NOT_FOUND = 'سوال مورد نظر پیدا نشد.';

    private const INVALID_WORD_COUNT = 'استفاده از تعداد کلمات خارج از حد مجاز.';

    private const INVALID_REPOSITORY_HOST = 'سرویس دهنده غیر مجاز.';

    private const INVALID_FILE_DATA = 'اطلاعات فایل ارسال شده اشتباه است.';

    private const INVALID_FILE_SIZE = 'اندازه فایل ارسال شده اشتباه است.';

    private const INVALID_FILE_TYPE = 'نوع فایل ارسال شده اشتباه است.';

    private const INVALID_CHOICE_OPTION = 'گزینه انتخاب شده بین گزینه‌ها وجود ندارد.';

    private const QUIZ_DURATION_IS_PAST = 'مدت زمان پاسخگویی شما به کوئیز به پایان رسیده است.';

    private const INVALID_LIKERT_RANGE = 'امتیاز داده شده اشتباه است.';

    private const ANSWERSHEET_NOT_IN_PROGRESS = 'امکان ثبت پاسخ وجود ندارد.';

    private const QUIZ_ALREADY_ANSWERED = 'شما قبلا به این سوال پاسخ داده‌اید.';

    public static function questionNotFound()
    {
        return new self(self::QUESTION_NOT_FOUND);
    }

    public static function invalidWordCount()
    {
        return new self(self::INVALID_WORD_COUNT);
    }

    public static function invalidRepositoryHost()
    {
        return new self(self::INVALID_REPOSITORY_HOST);
    }

    public static function invalidFileData()
    {
        return new self(self::INVALID_FILE_DATA);
    }

    public static function invalidFileSize()
    {
        return new self(self::INVALID_FILE_SIZE);
    }

    public static function invalidFileType()
    {
        return new self(self::INVALID_FILE_TYPE);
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
