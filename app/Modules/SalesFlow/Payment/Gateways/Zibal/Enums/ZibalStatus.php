<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Zibal\Enums;

enum ZibalStatus: int
{
    case InternalServerError = -2;
    case Waiting = -1;
    case NotVerified = 2;
    case UserCanceled = 3;
    case InvalidCartNumber = 4;
    case InsufficientFunds = 5;
    case InvalidPassword = 6;
    case TooManyRequest = 7;
    case NumberPaymentPerDayMoreThanAllowedLimit = 8;
    case AmountPaymentPerDayMoreThanAllowedLimit = 9;
    case IssuerOfTheCardInvalid = 10;
    case SwitchError = 11;
    case CardIsNotAccessible = 12;

    public static function ifRetryNeeded(mixed $status): bool
    {
        $status = is_numeric($status) ? (int) $status : $status;

        return in_array($status, [ZibalStatus::InternalServerError->value, ZibalStatus::NotVerified->value, ZibalStatus::SwitchError->value])
            || !in_array($status, array_column(ZibalStatus::cases(), 'value'));
    }

    public function toPersian()
    {
        return match ($this) {
            self::InternalServerError => 'خطای داخلی',
            self::Waiting => 'در انتظار پردخت',
            self::NotVerified => 'پرداخت شده - تاییدنشده',
            self::UserCanceled => 'تراکنش توسط کاربر لغو شد.',
            self::InvalidCartNumber => '‌شماره کارت نامعتبر می‌باشد.',
            self::InsufficientFunds => 'موجودی حساب کافی نمی‌باشد.',
            self::InvalidPassword => 'رمز واردشده اشتباه می‌باشد.',
            self::TooManyRequest => 'تعداد درخواست‌ها بیش از حد مجاز می‌باشد.',
            self::NumberPaymentPerDayMoreThanAllowedLimit => '‌تعداد پرداخت اینترنتی روزانه بیش از حد مجاز می‌باشد.',
            self::AmountPaymentPerDayMoreThanAllowedLimit => 'مبلغ پرداخت اینترنتی روزانه بیش از حد مجاز می‌باشد.',
            self::IssuerOfTheCardInvalid => '‌صادرکننده‌ی کارت نامعتبر می‌باشد.',
            self::SwitchError => '‌خطای سوییچ',
            self::CardIsNotAccessible => 'کارت قابل دسترسی نمی‌باشد.',
        };
    }
}
