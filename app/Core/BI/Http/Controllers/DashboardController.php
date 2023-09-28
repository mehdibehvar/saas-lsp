<?php

namespace App\Core\BI\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\UserSetting;
use App\Core\User\Facades\UserService;
use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function redirectToDefault()
    {
        $user = UserService::user();
        $pinedDashboard = UserSetting::getValue($user->id, 'pined_dashboard');
        if ($pinedDashboard) {
            $defaultDashboard = Dashboard::query()
                ->userHaveAccess($user)
                ->where('slug', '=', $pinedDashboard)
                ->where('is_active', '=', true)
                ->first();
        }
        if (!isset($defaultDashboard) || !$defaultDashboard) {
            $defaultDashboard = Dashboard::query()
                ->userHaveAccess($user)
                ->where('is_active', '=', true)
                ->orderBy('order')
                ->first();
        }
        if (!$defaultDashboard) {
            abort(403, 'شما به داشبورد دسترسی ندارید!');
        }

        return WebResponse::redirectWithParameter(
            'dashboard.screen',
            ['dashboard' => $defaultDashboard->slug],
        );
    }

    public function screen(Dashboard $dashboard)
    {
        $widgets = Widget::checkRequiredModules($dashboard->widgets)
            ->pluck('slug')->toArray();

        return WebResponse::view(
            'modules.dashboard.screen',
            compact('dashboard', 'widgets')
        );
    }

    public function pin(Dashboard $dashboard)
    {
        UserSetting::setValue(UserService::userId(), 'pined_dashboard', $dashboard->slug);

        return WebResponse::redirectWithParameter(
            'dashboard.screen',
            ['dashboard' => $dashboard->slug],
            ['success' => 'داشبورد با موفقیت پین شد.']
        );
    }
}
