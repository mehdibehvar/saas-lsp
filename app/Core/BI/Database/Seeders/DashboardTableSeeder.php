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
        $this->MaliDashboard();
    }

    private function userDashboard(): void
    {
        // TODO remove this section
        $dashboard = Dashboard::query()->where('slug', 'user')->first();
        if($dashboard) {
            $widgets = $dashboard->widgets;
            $dashboard->widgets()->detach();
            foreach ($widgets as $widget) {
                $widget->forceDelete();
            }
            $dashboard->forceDelete();
        }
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
            2,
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
            7,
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
            3,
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
            'داشبورد فروش',
            4,
            true,
            ['manager', 'marketing_manager', 'sales_manager', 'platform_owner'],
            [],
            $widgets
        ));
    }

    private function crmMonitoringDashboard(): void
    {
        // TODO remove this section
        $dashboard = Dashboard::query()->where('slug', 'crm_monitoring')->first();
        if($dashboard) {
            $dashboard->widgets()->detach();
            $dashboard->delete();
        }
        $widgets[] = Widget::query()->where('slug', 'crm-timeline')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            'crm-monitoring',
            'crm monitoring',
            'مانیتورینگ CRM',
            5,
            true,
            ['manager', 'marketing_manager','sales_manager', 'platform_owner'],
            [],
            $widgets
        ));
    }


    private function MaliDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'collective-sales')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'finance')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'customer-sale-times')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            'mali',
            'mali',
            'داشبورد مالی',
            6,
            true,
            ['manager', 'financial_manager', 'platform_owner'],
            [],
            $widgets
        ));
    }
}
