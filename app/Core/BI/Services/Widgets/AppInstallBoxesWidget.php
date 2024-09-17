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
        $totalAppInstall = User::query()
            ->whereDate('app_last_use_date', '>=', now()->startOfDay())
            ->count();
        $recent1MonthAppInstall = User::query()
            ->where('app_last_use_date', '>=', now()->subMonth()->startOfDay())
            ->count();
        $recent3MonthAppInstall = User::query()
            ->whereDate('app_last_use_date', '>=', now()->subMonths(3)->startOfDay())
            ->count();
        $recent12MonthAppInstall = User::query()
            ->whereDate('app_last_use_date', '>=', now()->subMonths(12)->startOfDay())
            ->count();

        return (new Card())
            ->addCard(
                'تعداد کل نصب',
                [
                    $totalAppInstall,
                ],
                ColorEnum::Primary,
                'si-chart-line'
            )
            ->addCard(
                'تعداد نصب در یک ماه اخیر',
                [
                    $recent1MonthAppInstall,
                ],
                ColorEnum::Warning,
                'si-chart-line',

            )
            ->addCard(
                'تعداد نصب در سه ماه اخیر',
                [
                    $recent3MonthAppInstall,
                ],
                ColorEnum::Success,
                'si-chart-line'
            )
            ->addCard(
                'تعداد نصب در 12 ماه اخیر',
                [
                    $recent12MonthAppInstall,
                ],
                ColorEnum::Danger,
                'si-chart-line'
            );
    }
}