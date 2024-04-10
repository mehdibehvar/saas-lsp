<?php

namespace App\Core\Quiz\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class QuizExceptions extends TechnicalException
{
    private const QUESTION_NOT_FOUND = 'سوال مورد نظر پیدا نشد.';
    private const INVALID_WORD_COUNT = 'استفاده از نعداد کلمات خارج از حد مجاز.';
    private const INVALID_REPOSITORY_HOST = 'سرویس دهنده غیر مجاز.';
    private const INVALID_FILE_DATA = 'اطلاعات فایل ارسال شده اشتباه است.';
    private const INVALID_FILE_SIZE = 'اندازه فایل ارسال شده اشتباه است.';
    private const INVALID_FILE_TYPE = 'نوع فایل ارسال شده اشتباه است.';
    private const INVALID_CHOICE_OPTION = 'گزینه انتخاب شده بین گزینه‌ها وجود ندارد.';
    private const QUIZ_DURATION_IS_PAST = 'مدت زمان پاسخگویی شما به کوئیز به پایان رسیده است.';
    private const INVALID_LIKERT_RANGE = 'امتیاز داده شده اشتباه است.';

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
}
