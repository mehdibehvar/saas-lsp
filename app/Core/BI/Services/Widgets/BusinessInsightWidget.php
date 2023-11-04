<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\CardType;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;

class BusinessInsightWidget extends BaseWidget
{
    public function hasTab(): bool
    {
        return false;
    }

    public function getStructure(): array
    {
        return [
            'type' => 'card',
            'method' => 'card',
        ];
    }

    public function card(): CardType
    {
        $usersCountRegisteredToday = User::query()
            ->whereDate('created_at', '>=', now()->startOfDay())
            ->count();
        $usersCountRegisteredYesterday = User::query()
            ->whereBetween('created_at', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()])
            ->count();
        $usersCountRegisteredCurrentMonth = User::query()
            ->whereDate('created_at', '>=', verta()->startMonth()->toCarbon())
            ->count();
        $usersCountRegisteredCurrentYear = User::query()
            ->whereDate('created_at', '>=', verta()->startYear()->toCarbon())
            ->count();

        $paymentsCountToday = Payment::query()
            ->where('status', '=', PaymentStatus::PAID->value)
            ->whereDate('verified_at', '>=', now()->startOfDay())
            ->count();
        $paymentsAmountToday = Payment::query()
            ->where('status', '=', PaymentStatus::PAID->value)
            ->whereDate('verified_at', '>=', now()->startOfDay())
            ->sum('amount');

        $paymentsCountYesterday = Payment::query()
            ->where('status', '=', PaymentStatus::PAID->value)
            ->whereBetween('verified_at', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()])
            ->count();
        $paymentsAmountYesterday = Payment::query()
            ->where('status', '=', PaymentStatus::PAID->value)
            ->whereBetween('verified_at', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()])
            ->sum('amount');

        $paymentsCountCurrentMonth = Payment::query()
            ->where('status', '=', PaymentStatus::PAID->value)
            ->whereDate('verified_at', '>=', verta()->startMonth()->toCarbon())
            ->count();
        $paymentsAmountCurrentMonth = Payment::query()
            ->where('status', '=', PaymentStatus::PAID->value)
            ->whereDate('verified_at', '>=', verta()->startMonth()->toCarbon())
            ->sum('amount');

        $paymentsCountCurrentYear = Payment::query()
            ->where('status', '=', PaymentStatus::PAID->value)
            ->whereDate('verified_at', '>=', verta()->startYear()->toCarbon())
            ->count();
        $paymentsAmountCurrentYear = Payment::query()
            ->where('status', '=', PaymentStatus::PAID->value)
            ->whereDate('verified_at', '>=', verta()->startYear()->toCarbon())
            ->sum('amount');

        return (new CardType())
            ->addCard(
                'امروز، '.nice_date(now(), 'l %d %B'),
                [
                    "$usersCountRegisteredToday کاربر",
                    "$paymentsCountToday خرید",
                    nice_price($paymentsAmountToday),
                ],
                ColorEnum::Primary,
                'si-chart-line'
            )
            ->addCard(
                'دیروز، '.nice_date(now()->subDay(), 'l %d %B'),
                [
                    "$usersCountRegisteredYesterday کاربر",
                    "$paymentsCountYesterday خرید",
                    nice_price($paymentsAmountYesterday),
                ],
                ColorEnum::Warning,
                'si-chart-line',

            )
            ->addCard(
                'ماه جاری، '.nice_date(now(), '%B'),
                [
                    "$usersCountRegisteredCurrentMonth کاربر",
                    "$paymentsCountCurrentMonth خرید",
                    nice_price($paymentsAmountCurrentMonth),
                ],
                ColorEnum::Success,
                'si-chart-line'
            )
            ->addCard(
                'سال جاری، '.nice_date(now(), 'Y'),
                [
                    "$usersCountRegisteredCurrentYear کاربر",
                    "$paymentsCountCurrentYear خرید",
                    nice_price($paymentsAmountCurrentYear),
                ],
                ColorEnum::Danger,
                'si-chart-line'
            );
    }
}