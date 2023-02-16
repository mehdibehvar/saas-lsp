<?php

namespace App\Modules\Survey\Enums;

enum SurveyItemType: int
{
    case Content = 0;
    case ShortText = 1;
    case LongText = 2;
    case MultipleChoice = 3;
    case SelectionChoice = 4;
    case Email = 5;
    case Number = 6;
    case Rating = 7;
    case Url = 8;
    case File = 9;
    case Payment = 10;

    public function toPersian(): string
    {
        return match ($this) {
            SurveyItemType::Content => 'محتوا',
            SurveyItemType::ShortText => 'متن کوتاه',
            SurveyItemType::LongText => 'متن طولانی',
            SurveyItemType::MultipleChoice => 'چند گزینه',
            SurveyItemType::SelectionChoice => 'چک باکس',
            SurveyItemType::Email => 'ایمیل',
            SurveyItemType::Number => 'شماره',
            SurveyItemType::Url => 'آدرس اینترنتی',
            SurveyItemType::Rating => 'رتبه بندی',
            SurveyItemType::File => 'فایل',
            SurveyItemType::Payment => 'پرداخت',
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
}
