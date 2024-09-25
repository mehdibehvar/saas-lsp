<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BI\Database\Seeders;

use App\Core\BI\DTOs\DashboardDTO;
use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use App\Core\BI\Services\DashboardService;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;

class DashboardTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->userDashboard();
        $this->managementDashboard();
        $this->teacherDashboard();
        $this->teacherSaleDashboard();
        $this->mentorDashboard();
        $this->saleDashboard();
        $this->crmMonitoringDashboard();
    }

    private function userDashboard(): void
    {
        $roles = Position::all()->pluck('name_en')->toArray();

        $widgets[] = Widget::query()->where('slug', 'user-insight')->first(['id'])->id;
        $widgets[] = Widget::query()->where('slug', 'lms-user-course')->first(['id'])->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            'user',
            'user',
            'داشبورد کاربری',
            1,
            true,
            $roles,
            [],
            $widgets
        ));
    }

    private function managementDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'sales-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'sales-chart')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'course-sales-chart')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'app-install-boxes')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            'management',
            'management dashboard',
            'داشبورد مدیریت',
            1,
            true,
            ['manager', 'marketing_manager', 'platform_owner'],
            [],
            $widgets
        ));
    }

    private function teacherDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'teacher-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-sales-chart')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-courses')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-course-sales-chart')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            'teacher',
            'teacher dashboard',
            'داشبورد مدرس',
            1,
            true,
            ['teacher', 'platform_owner'],
            [],
            $widgets
        ));
    }

    private function teacherSaleDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'teacher-filter')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-sales-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-static-text')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-sales-lists')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            'teacher-sale',
            'teacher sale dashboard',
            'داشبورد جزئیات درآمد مدرس',
            1,
            true,
            ['teacher', 'platform_owner'],
            [],
            $widgets
        ));
    }

    private function mentorDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'mentor-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'mentor-topic-lists')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'mentor-activities-chart')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            'mentor',
            'mentor dashboard',
            'داشبورد منتور',
            1,
            true,
            ['teacher', 'senior_lms_support', 'lms_support', 'platform_owner'],
            [],
            $widgets
        ));
    }

    private function saleDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'lms-sale-lead-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'lms-sale-lead-courses')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'lms-sale-team-stats')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            'lms-sale',
            'lms sale dashboard',
            'داشبورد فروش آموزش',
            1,
            true,
            ['manager', 'marketing_manager', 'sales_manager', 'platform_owner'],
            [],
            $widgets
        ));
    }

    private function crmMonitoringDashboard(): void
    {
        // TODO remove this section
        $dashboard = \App\Core\BI\Entities\Dashboard::query()->where('slug', 'crm_monitoring')->first();
        if($dashboard) {
            $dashboard->widgets()->detach();
            $dashboard->delete();
        }
        $widgets[] = Widget::query()->where('slug', 'crm-timeline')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            'crm-monitoring',
            'crm monitoring',
            'داشبورد مانیتورینگ CRM',
            1,
            true,
            ['manager', 'marketing_manager','sales_manager', 'platform_owner'],
            [],
            $widgets
        ));
    }
}
