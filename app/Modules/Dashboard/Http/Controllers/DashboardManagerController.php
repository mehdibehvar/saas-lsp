<?php

namespace App\Modules\Dashboard\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Dashboard\Database\Seeders\WidgetTableSeeder;
use App\Modules\Dashboard\Entities\Dashboard;
use App\Modules\Dashboard\Entities\Widget;
use App\Modules\Dashboard\Http\Filters\DashboardFilter;
use App\Modules\Dashboard\Utilities\DashboardUtility;
use App\Modules\Dashboard\Validators\DashboardValidator;
use Illuminate\Http\Request;

class DashboardManagerController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $dashboards = (new DashboardFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($pageSize);
        DashboardUtility::loadAllowedRoles($dashboards->items());
        DashboardUtility::loadAllowedUsers($dashboards->items());

        return WebResponse::view(
            'modules.dashboard-manager.list',
            compact('dashboards')
        );
    }

    public function add()
    {
        $widgets = Widget::query()->get(['id', 'title', 'payload']);

        return WebResponse::view(
            'modules.dashboard-manager.form',
            compact('widgets')
        );
    }

    public function edit(Dashboard $dashboard)
    {
        $widgets = Widget::query()->get(['id', 'title', 'payload']);
        $dashboard->load(['widgets']);

        return WebResponse::view(
            'modules.dashboard-manager.form',
            compact('dashboard', 'widgets')
        );
    }

    public function createOrUpdate(Request $request, Dashboard $dashboard)
    {
        $validator = DashboardValidator::validateOrFail($request->all());
        $data = $validator->only([
            'slug', 'name_en', 'name_fa', 'order', 'widgets',
            'is_active', 'allowed_roles', 'allowed_users',
        ]);

        $dashboard->slug = $data['slug'];
        $dashboard->name_en = $data['name_en'];
        $dashboard->name_fa = $data['name_fa'];
        $dashboard->order = $data['order'];
        $dashboard->is_active = isset($data['is_active']);
        $dashboard->allowed_roles = $data['allowed_roles'] ?? [];
        $dashboard->allowed_users = $data['allowed_users'] ?? [];
        $dashboard->save();

        $dashboard->widgets()->sync($data['widgets']);

        return JsonResponse::success('داشبورد با موفقیت ذخیره شد.');
    }

    public function delete(Dashboard $dashboard)
    {
        $dashboard->delete();

        return JsonResponse::success('داشبورد با موفقیت حذف شد.');
    }
}
