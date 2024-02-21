<?php

namespace App\Core\BI\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BI\Services\WidgetService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Entities\Setting;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use Illuminate\Database\QueryException;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function redirectToDefault()
    {
        /** @var User $user */
        $user = UserService::user();
        $pinedDashboard = $user->getSetting('pined_dashboard');
        /** @var Dashboard $defaultDashboard */
        if ($pinedDashboard) {
            $defaultDashboard = Dashboard::query()
                ->userHaveAccess($user)
                ->where('slug', '=', $pinedDashboard)
                ->where('is_active', '=', true)
                ->where('show_in_menu', true)
                ->first();
        }
        if (! isset($defaultDashboard) || ! $defaultDashboard) {
            $defaultDashboard = Dashboard::query()
                ->userHaveAccess($user)
                ->where('is_active', '=', true)
                ->where('show_in_menu', true)
                ->orderBy('order')
                ->first();
        }
        if (! $defaultDashboard) {
            // We are sure of the existence of this dashboard because it was created in Seeders.
            $defaultDashboard = Dashboard::query()
                ->where('slug', '=', 'user')
                ->first();
        }

        return WebResponse::redirectWithParameter(
            'dashboard.screen',
            ['dashboard' => $defaultDashboard->slug],
        );
    }

    public function screen(Dashboard $dashboard)
    {
        $user = UserService::user();
        $userIsManager = has_min_access(RoleLevel::Manager, 'dashboard', $user);
        $currentDashboard = $dashboard;
        $dashboards = collect([$dashboard]);

        if ($dashboard->show_in_menu) {
            $dashboards = Dashboard::query()
                ->userHaveAccess($user)
                ->where('is_active', '=', true)
                ->where('show_in_menu', true)
                ->orderBy('order')
                ->get();
        }

        $widgets = WidgetService::checkRequiredModules($dashboard)->pluck('slug');

        return WebResponse::view(
            'modules.dashboard.screen',
            compact('currentDashboard', 'widgets', 'userIsManager', 'dashboards')
        );
    }

    public function widget(Dashboard $dashboard, Widget $widget, ?string $method = null)
    {
        $data = (new WidgetService())->widgetRender($dashboard, $widget, $method);

        return JsonResponse::success('success', $data);
    }

    public function pin(Dashboard $dashboard)
    {
        /** @var User $user */
        $user = UserService::user();

        try {
            $user->storeSetting('pined_dashboard', $dashboard->slug);
        } catch (QueryException $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15));

            return WebResponse::redirectBack()->withErrors('مشکلی رخ داده است لطفا مجددا تلاش کنید.');
        }

        return WebResponse::redirectWithParameter(
            'dashboard.screen',
            ['dashboard' => $dashboard->slug],
            ['success' => 'داشبورد با موفقیت پین شد.']
        );
    }
}
