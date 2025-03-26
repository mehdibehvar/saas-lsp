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
        $this->educationDashboard();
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
            slug: 'management',
            nameEn: 'management dashboard',
            nameFa: 'داشبورد مدیریت',
            order: 1,
            isActive: true,
            allowedRoles: ['manager', 'marketing_manager', 'platform_owner'],
            allowedUsers: [],
            widgets: $widgets
        ));
    }

    private function teacherDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'teacher-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-sales-chart')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-courses')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-course-sales-chart')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            slug: 'teacher',
            nameEn: 'teacher dashboard',
            nameFa: 'داشبورد مدرس',
            order: 2,
            isActive: true,
            allowedRoles: ['teacher', 'platform_owner'],
            allowedUsers: [],
            widgets: $widgets
        ));
    }

    private function teacherSaleDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'teacher-filter')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-sales-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-static-text')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'teacher-sales-lists')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            slug: 'teacher-sale',
            nameEn: 'teacher sale dashboard',
            nameFa: 'داشبورد جزئیات درآمد مدرس',
            order: 7,
            isActive: true,
            allowedRoles: ['teacher', 'platform_owner'],
            allowedUsers: [],
            widgets: $widgets
        ));
    }

    private function mentorDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'mentor-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'mentor-topic-lists')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'mentor-activities-chart')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            slug: 'mentor',
            nameEn: 'mentor dashboard',
            nameFa: 'داشبورد منتور',
            order: 3,
            isActive: true,
            allowedRoles: ['teacher', 'senior_lms_support', 'lms_support', 'platform_owner'],
            allowedUsers: [],
            widgets: $widgets
        ));
    }

    private function saleDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'lms-sale-lead-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'lms-sale-lead-courses')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'lms-sale-team-stats')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            slug: 'lms-sale',
            nameEn: 'lms sale dashboard',
            nameFa: 'داشبورد فروش',
            order: 4,
            isActive: true,
            allowedRoles: ['manager', 'marketing_manager', 'sales_manager', 'platform_owner'],
            allowedUsers: [],
            widgets: $widgets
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
            slug: 'crm-monitoring',
            nameEn: 'crm monitoring',
            nameFa: 'مانیتورینگ CRM',
            order: 5,
            isActive: true,
            allowedRoles: ['manager', 'marketing_manager','sales_manager', 'platform_owner'],
            allowedUsers: [],
            widgets: $widgets
        ));
    }

    private function MaliDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'collective-sales')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'finance')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'customer-sale-times')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            slug: 'mali',
            nameEn: 'mali',
            nameFa: 'داشبورد مالی',
            order: 6,
            isActive: true,
            allowedRoles: ['manager', 'financial_manager', 'platform_owner'],
            allowedUsers: [],
            widgets: $widgets
        ));
    }

    private function educationDashboard(): void
    {
        $widgets[] = Widget::query()->where('slug', 'education-boxes')->first('id')->id;
        $widgets[] = Widget::query()->where('slug', 'course-status')->first('id')->id;

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            slug: 'education',
            nameEn: 'education dashboard',
            nameFa: 'داشبورد آموزش',
            order: 8,
            isActive: true,
            allowedRoles: ['manager', 'system_admin', 'platform_owner', 'educational_manager', 'marketing_manager', 'sales_manager'],
            allowedUsers: [],
            widgets: $widgets
        ));
    }
}
