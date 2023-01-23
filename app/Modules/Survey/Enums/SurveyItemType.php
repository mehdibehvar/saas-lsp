<?php

namespace App\Modules\Survey\Enums;

enum SurveyItemType: int
{
    case Content = 0;
    case Text = 1;
    case Textarea = 2;
    case Select = 3;
    case Checkbox = 4;
    case Radio = 5;
    case Number = 6;
    case Datetime = 7;
    case Url = 8;
    case Rating = 9;
    case File = 10;
    case Payment = 11;

    public function toPersian(): string
    {
        return match ($this) {
            SurveyItemType::Content => 'محتوا',
            SurveyItemType::Text => 'متن کوتاه',
            SurveyItemType::Textarea => 'متن طولانی',
            SurveyItemType::Select => 'چند گزینه',
            SurveyItemType::Checkbox => 'چک باکس',
            SurveyItemType::Radio => 'دکمه رادیویی',
            SurveyItemType::Number => 'شماره',
            SurveyItemType::Datetime => 'تاریخ و زمان',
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
