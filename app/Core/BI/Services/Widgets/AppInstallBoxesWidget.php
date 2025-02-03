<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Card;
use App\Core\BI\Services\Types\Structure;
use App\Core\User\Entities\User;

class AppInstallBoxesWidget extends BaseWidget
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('card', 'card');
    }

    public function card(): Card
    {
        $todayAppInstall = User::query()
            ->whereDate('app_install_date', '>=', now()->startOfDay())
            ->count();
        $recent1MonthAppInstall = User::query()
            ->where('app_install_date', '>=', now()->subMonth()->startOfDay())
            ->count();
        $recent12MonthAppInstall = User::query()
            ->whereDate('app_install_date', '>=', now()->subMonths(12)->startOfDay())
            ->count();
        $totalAppInstall = User::query()
            ->count();

        return (new Card())
            ->addCard(
                'تعداد نصب امروز',
                [
                    $todayAppInstall,
                ],
                ColorEnum::Primary,
                'si-chart-line'
            )
            ->addCard(
                'تعداد نصب ۱ ماه اخیر',
                [
                    $recent1MonthAppInstall,
                ],
                ColorEnum::Warning,
                'si-chart-line',

            )
            ->addCard(
                'تعداد نصب ۱ سال اخیر',
                [
                    $recent12MonthAppInstall,
                ],
                ColorEnum::Success,
                'si-chart-line'
            )
            ->addCard(
                'تعداد نصب کل',
                [
                    $totalAppInstall,
                ],
                ColorEnum::Danger,
                'si-chart-line'
            );
    }
}