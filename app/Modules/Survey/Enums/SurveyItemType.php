<?php

namespace App\Modules\Survey\Enums;

enum SurveyItemType: int
{
    case Content = 0;
    case ShortText = 1;
    case LongText = 2;
    case MultipleChoice = 3;
    case DropdownList = 4;
    case Email = 5;
    case Number = 6;
    case Rating = 7;
    case Url = 8;
    case File = 9;
    case Payment = 10;
    case Page = 11;
    case WelcomePage = 12;
    case ThanksPage = 13;
    case SelectCandidate = 14;
    case QuizResult = 15;

    public function toPersian(): string
    {
        return match ($this) {
            SurveyItemType::Content => 'محتوا',
            SurveyItemType::ShortText => 'متن کوتاه',
            SurveyItemType::LongText => 'متن طولانی',
            SurveyItemType::MultipleChoice => 'چند گزینه',
            SurveyItemType::DropdownList => 'لیست کشویی',
            SurveyItemType::Email => 'ایمیل',
            SurveyItemType::Number => 'شماره',
            SurveyItemType::Url => 'آدرس اینترنتی',
            SurveyItemType::Rating => 'رتبه بندی',
            SurveyItemType::File => 'فایل',
            SurveyItemType::Payment => 'پرداخت',
            SurveyItemType::Page => 'صفحه',
            SurveyItemType::WelcomePage => 'صفحه خوش آمدگویی',
            SurveyItemType::ThanksPage => 'صفحه تشکر',
            SurveyItemType::SelectCandidate => 'پیشنهاد کاندیدا',
            SurveyItemType::QuizResult => 'نتایج آزمون کاربر'
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (self::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }

    public static function englishList(): array
    {
        $list = [];
        foreach (self::cases() as $case) {
            $list[$case->name] = $case->value;
        }

        return $list;
    }
}
