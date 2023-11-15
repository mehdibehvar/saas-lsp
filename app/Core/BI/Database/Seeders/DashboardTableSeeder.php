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
        /* @var Widget $userWidget */
        $userWidget = Widget::query()->where('slug', '=', 'user-insight')->first();
        $userDashboard->widgets()->sync($userWidget->id);
    }
}
