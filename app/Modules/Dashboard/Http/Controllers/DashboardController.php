<?php

namespace App\Modules\Dashboard\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\Dashboard\Database\Seeders\WidgetTableSeeder;
use App\Modules\Dashboard\Entities\Widget;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function index()
    {
//        (new WidgetTableSeeder())->run();
        $widgets = Widget::query()
            ->userHaveAccess(UserService::user())
            ->where('is_active', '=', true)
            ->orderBy('order')
            ->get();
        $widgets = Widget::checkRequiredModules($widgets)
            ->pluck('slug')->toArray();

        return WebResponse::view(
            'modules.dashboard.index',
            compact('widgets')
        );
    }
}
