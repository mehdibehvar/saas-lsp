<?php

namespace App\Core\BI\Database\Seeders;

use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;

class DashboardTableSeeder extends Seeder
{
    public function run()
    {
        $this->dashboardManagement();
    }

    private function dashboardManagement()
    {
        $roles = Position::all()->pluck('name_en')->toArray();
        /* @var Dashboard $userDashboard */
        $userDashboard = Dashboard::query()->updateOrCreate(['slug' => 'user'], [
            'name_fa' => 'داشبورد کاربری',
            'name_en' => 'User',
            'order' => 1,
            'is_active' => 1,
            'allowed_roles' => $roles,
            'allowed_users' => [],
        ]);

        $userWidgets = Widget::query()->whereIn('slug', ['user-insight', 'lms-user-course'])->get(['id']);
        $userDashboard->widgets()->sync($userWidgets->pluck('id')->toArray());

        /** @var Dashboard $dashboard */
        $dashboard = Dashboard::query()->updateOrCreate(['slug' => 'management'], [
            'name_fa' => 'داشبورد مدیریت',
            'name_en' => 'management dashboard',
            'order' => 1,
            'is_active' => 1,
            'allowed_roles' => ['manager', 'marketing_manager'],
            'allowed_users' => [],
        ]);

        $widgetId = Widget::query()->where('slug', 'sales-boxes')->first('id')->id;
        $dashboard->widgets()->sync([$widgetId => ['order' => 1]], false);
        $widgetId = Widget::query()->where('slug', 'sales-chart')->first('id')->id;
        $dashboard->widgets()->sync([$widgetId => ['order' => 2]], false);
        $widgetId = Widget::query()->where('slug', 'course-sales-chart')->first('id')->id;
        $dashboard->widgets()->sync([$widgetId => ['order' => 3]], false);
    }
}
