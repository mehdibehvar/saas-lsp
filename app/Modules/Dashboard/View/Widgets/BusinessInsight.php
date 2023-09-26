<?php

namespace App\Modules\Dashboard\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Illuminate\View\Component;

class BusinessInsight extends Component
{
    public function render()
    {
        $userStats = [
            'usersCountRegisteredToday' => User::query()
                ->whereDate('created_at', '>=', now()->startOfDay())->count(),
            'usersCountRegisteredYesterday' => User::query()
                ->whereBetween('created_at', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()])
                ->count(),
            'usersCountRegisteredCurrentMonth' => User::query()
                ->whereDate('created_at', '>=', now()->startOfMonth())->count(),
            'usersCountRegisteredCurrentYear' => User::query()
                ->whereDate('created_at', '>=', now()->startOfYear())->count(),
        ];

        $paymentStats = [
            'paymentsCountToday' => Payment::query()
                ->where('status', '=', PaymentStatus::PAID->value)
                ->whereDate('created_at', '>=', now()->startOfDay())->count(),
            'paymentsAmountToday' => Payment::query()
                ->where('status', '=', PaymentStatus::PAID->value)
                ->whereDate('created_at', '>=', now()->startOfDay())->sum('amount'),

            'paymentsCountYesterday' => Payment::query()
                ->where('status', '=', PaymentStatus::PAID->value)
                ->whereBetween('created_at', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()])
                ->count(),
            'paymentsAmountYesterday' => Payment::query()
                ->where('status', '=', PaymentStatus::PAID->value)
                ->whereBetween('created_at', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()])
                ->sum('amount'),

            'paymentsCountCurrentMonth' => Payment::query()
                ->where('status', '=', PaymentStatus::PAID->value)
                ->whereDate('created_at', '>=', now()->startOfMonth())->count(),
            'paymentsAmountCurrentMonth' => Payment::query()
                ->where('status', '=', PaymentStatus::PAID->value)
                ->whereDate('created_at', '>=', now()->startOfMonth())->sum('amount'),

            'paymentsCountCurrentYear' => Payment::query()
                ->where('status', '=', PaymentStatus::PAID->value)
                ->whereDate('created_at', '>=', now()->startOfYear())->count(),
            'paymentsAmountCurrentYear' => Payment::query()
                ->where('status', '=', PaymentStatus::PAID->value)
                ->whereDate('created_at', '>=', now()->startOfYear())->sum('amount'),
        ];

        return WebResponse::view(
            'modules.dashboard.widgets.business-insight',
            compact('userStats', 'paymentStats')
        );
    }
}
