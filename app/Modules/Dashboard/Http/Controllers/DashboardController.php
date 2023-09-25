<?php

namespace App\Modules\Dashboard\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\Dashboard\Entities\Dashboard;
use App\Modules\Dashboard\Entities\Widget;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function customBuilt()
    {
        $widgets = Widget::query()
            ->userHaveAccess(UserService::user())
            ->where('is_active', '=', true)
            ->orderBy('order')
            ->get();
        $widgets = Widget::checkRequiredModules($widgets)
            ->pluck('slug')->toArray();

        return WebResponse::view(
            'modules.dashboard.main-dashboard',
            compact('widgets')
        );
    }

    public function dedicated(Dashboard $dashboard)
    {
        $widgets = $dashboard->widgets()->userHaveAccess(UserService::user())->get();
        $widgets = Widget::checkRequiredModules($widgets)
            ->pluck('slug')->toArray();

        return WebResponse::view(
            'modules.dashboard.screen',
            compact('dashboard', 'widgets')
        );
    }

    public function widgetManager(Request $request)
    {
        $widgets = $request->get('widgets');

        Widget::query()
            ->whereIn('id', $widgets ?? [])
            ->update(['is_active' => 1]);

        Widget::query()
            ->whereNotIn('id', $widgets ?? [])
            ->update(['is_active' => 0]);

        return JsonResponse::success('ذخیره شد.');
    }
}
