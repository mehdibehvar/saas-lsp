<?php

namespace App\Core\BI\Database\Seeders;

use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use Illuminate\Database\Seeder;

class DashboardTableSeeder extends Seeder
{
    public function run()
    {
        $this->dashboardManagement();
    }

    private function dashboardManagement()
    {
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
