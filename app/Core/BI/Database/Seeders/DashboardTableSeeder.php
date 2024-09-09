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
        $mm = Dashboard::query()->where('slug', '=', 'mm')->first();
        if ($mm) {
            $mm->widgets()->detach();
            $mm->delete();
        }

        $this->userDashboard();
        $this->managementDashboard();
        $this->teacherDashboard();
        $this->teacherSaleDashboard();
        $this->mentorDashboard();
        $this->saleDashboard();
    }

    private function userDashboard()
    {
        $roles = Position::all()->pluck('name_en')->toArray();
        /** @var Dashboard $userDashboard */
        $userDashboard = Dashboard::query()->updateOrCreate(['slug' => 'user'], [
            'name_fa' => 'داشبورد کاربری',
            'name_en' => 'User',
            'order' => 1,
            'is_active' => 1,
            'allowed_roles' => $roles,
            'allowed_users' => [],
        ]);

        $widgetFirstId = Widget::query()->where('slug', 'user-insight')->first(['id'])->id;
        $widgetSecondId = Widget::query()->where('slug', 'lms-user-course')->first(['id'])->id;
        $userDashboard->widgets()->sync([
            $widgetFirstId => ['order' => 1],
            $widgetSecondId => ['order' => 2],
        ], false);
    }

    private function managementDashboard()
    {
        /** @var Dashboard $dashboard */
        $dashboard = Dashboard::query()->updateOrCreate(['slug' => 'management'], [
            'name_fa' => 'داشبورد مدیریت',
            'name_en' => 'management dashboard',
            'order' => 1,
            'is_active' => 1,
            'allowed_roles' => ['manager', 'marketing_manager', 'platform_owner'],
            'allowed_users' => [],
        ]);

        $widgetFirstId = Widget::query()->where('slug', 'sales-boxes')->first('id')->id;
        $widgetSecondId = Widget::query()->where('slug', 'sales-chart')->first('id')->id;
        $widgetThirdId = Widget::query()->where('slug', 'course-sales-chart')->first('id')->id;
        $dashboard->widgets()->sync([
            $widgetFirstId => ['order' => 1],
            $widgetSecondId => ['order' => 2],
            $widgetThirdId => ['order' => 3]
        ], false);
    }

    private function teacherDashboard()
    {
        /** @var Dashboard $dashboard */
        $dashboard = Dashboard::query()->updateOrCreate(['slug' => 'teacher'], [
            'name_fa' => 'داشبورد مدرس',
            'name_en' => 'teacher dashboard',
            'order' => 1,
            'is_active' => 1,
            'allowed_roles' => ['teacher', 'platform_owner'],
            'allowed_users' => [],
        ]);

        $widgetFirstId = Widget::query()->where('slug', 'teacher-boxes')->first('id')->id;
        $widgetSecondId = Widget::query()->where('slug', 'teacher-sales-chart')->first('id')->id;
        $widgetThirdId = Widget::query()->where('slug', 'teacher-courses')->first('id')->id;
        $widgetFourthId = Widget::query()->where('slug', 'teacher-course-sales-chart')->first('id')->id;
        $dashboard->widgets()->sync([
            $widgetFirstId => ['order' => 1],
            $widgetSecondId => ['order' => 2],
            $widgetThirdId => ['order' => 3],
            $widgetFourthId => ['order' => 4],
        ], false);
    }

    private function teacherSaleDashboard()
    {
        /** @var Dashboard $dashboard */
        $dashboard = Dashboard::query()->updateOrCreate(['slug' => 'teacher-sale'], [
            'name_fa' => 'داشبورد جزئیات درآمد مدرس',
            'name_en' => 'teacher sale dashboard',
            'order' => 1,
            'is_active' => 1,
            'show_in_menu' => 0,
            'allowed_roles' => ['teacher', 'platform_owner'],
            'allowed_users' => [],
        ]);

        $widgetFirstId = Widget::query()->where('slug', 'teacher-filter')->first('id')->id;
        $widgetSecondId = Widget::query()->where('slug', 'teacher-sales-boxes')->first('id')->id;
        $widgetThirdId = Widget::query()->where('slug', 'teacher-static-text')->first('id')->id;
        $widgetFourthId = Widget::query()->where('slug', 'teacher-sales-lists')->first('id')->id;
        $dashboard->widgets()->sync([
            $widgetFirstId => ['order' => 1],
            $widgetSecondId => ['order' => 2],
            $widgetThirdId => ['order' => 3],
            $widgetFourthId => ['order' => 4],
        ], false);
    }

    private function mentorDashboard()
    {
        /** @var Dashboard $dashboard */
        $dashboard = Dashboard::query()->updateOrCreate(['slug' => 'mentor'], [
            'name_fa' => 'داشبورد منتور',
            'name_en' => 'mentor dashboard',
            'order' => 1,
            'is_active' => 1,
            'allowed_roles' => ['teacher', 'senior_lms_support','lms_support', 'platform_owner'],
            'allowed_users' => [],
        ]);

        $widgetFirstId = Widget::query()->where('slug', 'mentor-boxes')->first('id')->id;
        $widgetSecondId = Widget::query()->where('slug', 'mentor-topic-lists')->first('id')->id;
        $widgetThirdId = Widget::query()->where('slug', 'mentor-activities-chart')->first('id')->id;
        $dashboard->widgets()->sync([
            $widgetFirstId => ['order' => 1],
            $widgetSecondId => ['order' => 2],
            $widgetThirdId => ['order' => 3],
        ], false);
    }

    private function saleDashboard()
    {
        Dashboard::query()->where('slug', 'sale')->update(['slug' => 'lms_sale']);
        /** @var Dashboard $dashboard */
        $dashboard = Dashboard::query()->updateOrCreate(['slug' => 'lms_sale'], [
            'name_fa' => 'داشبورد فروش آموزش',
            'name_en' => 'lms sale dashboard',
            'order' => 1,
            'is_active' => 1,
            'allowed_roles' => ['manager', 'marketing_manager','sales_manager', 'platform_owner'],
            'allowed_users' => [],
        ]);

        $widgetFirstId = Widget::query()->where('slug', 'lms-sale-lead-boxes')->first('id')->id;
        $widgetSecondId = Widget::query()->where('slug', 'lms-sale-lead-courses')->first('id')->id;
        $widgetThirdId = Widget::query()->where('slug', 'lms-sale-team-stats')->first('id')->id;
        $dashboard->widgets()->sync([
            $widgetFirstId => ['order' => 1],
            $widgetSecondId => ['order' => 2],
            $widgetThirdId => ['order' => 3],
        ], false);
    }
}
