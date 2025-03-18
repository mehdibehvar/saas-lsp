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

namespace Database\Seeders;

use App\Core\Access\Entities\Role;
use App\Core\Access\Enums\RoleLevel;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    private Collection $roles;

    public function run(): void
    {
        $this->prepareRoles();

        Position::query()->updateOrCreate([
            'id' => 42,
        ], [
            'name_fa'   => 'مالک پلتفرم',
            'name_en'   => 'platform_owner',
            'is_hiring' => 0,
            'hidden'    => true,
            'meta'      => '{"min_salary": 10000, "max_salary": 10000}',
            'roles'     => Role::query()
                ->where('level', RoleLevel::Manager)
                ->get()
                ->pluck('id')
                ->toArray(),
        ]);

        $this->createManagerPositions();
        $this->createBlogPositions();
        $this->createSeoPositions();
        $this->createLmsPositions();
        $this->createHlmsPositions();
        $this->createMarketingPositions();
        $this->createPaymentPositions();
        $this->createKnowledgeBasePositions();
        $this->createHumanResourcePositions();
        $this->createProcessPositions();
    }

    private function createProcessPositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 37,
        ], [
            'name_en'   => 'business_process_manager',
            'name_fa'   => 'مدیر فرایند',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'bpm_manager', 'media_manager', 'lms_reader', 'salesflow_reader']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 38,
        ], [
            'name_en'   => 'task_manager',
            'name_fa'   => 'تسک منیجر',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'bpm_editor', 'media_manager', 'lms_reader', 'salesflow_reader']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 39,
        ], [
            'name_en'   => 'slanderer',
            'name_fa'   => 'تنخواه گردان',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 0, "max_salary": 0}',
            'roles'     => $this->getRoleIds(['accounting_author', 'okb_author', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 40,
        ], [
            'name_en'   => 'employee',
            'name_fa'   => 'کارمند سازمان',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 0, "max_salary": 0}',
            'roles'     => $this->getRoleIds(['no_access']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 41,
        ], [
            'name_en'   => 'user',
            'name_fa'   => 'کاربر عادی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 0, "max_salary": 0}',
            'roles'     => $this->getRoleIds(['no_access']),
        ]);

        Position::query()
            ->where('name_fa', '=', 'برنامه نویس')
            ->where('name_en', '=', 'user')
            ->delete()
        ;

        Position::query()->updateOrCreate([
            'id' => 43,
        ], [
            'name_en'   => 'developer',
            'name_fa'   => 'برنامه نویس',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 0, "max_salary": 0}',
            'roles'     => $this->getRoleIds(['no_access', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 44,
        ], [
            'name_en'   => 'dev_team_lead',
            'name_fa'   => 'مدیر تیم برنامه نویسی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 0, "max_salary": 0}',
            'roles'     => $this->getRoleIds(['platform_supervisor', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 45,
        ], [
            'name_en'   => 'user_manager',
            'name_fa'   => 'مدیر کاربران',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 0, "max_salary": 0}',
            'roles'     => $this->getRoleIds(['user_supervisor', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 46,
        ], [
            'name_en'   => 'web_master',
            'name_fa'   => 'وب مستر',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 0, "max_salary": 0}',
            'roles'     => $this->roles->filter(static fn ($role) => !str($role->name_en)->contains(['bpms', 'accounting', 'salesflow', 'platform']))->pluck('id')->toArray(),
        ]);
    }

    private function createHumanResourcePositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 33,
        ], [
            'name_en'   => 'hr_manager',
            'name_fa'   => 'مدیر منابع انسانی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'hr_manager', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 34,
        ], [
            'name_en'   => 'hr_expert',
            'name_fa'   => 'کارشناس منابع انسانی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'hr_editor', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 35,
        ], [
            'name_en'   => 'pr_manager',
            'name_fa'   => 'مدیر روابط عمومی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 36,
        ], [
            'name_en'   => 'pr_expert',
            'name_fa'   => 'کارشناس روابط عمومی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'media_manager']),
        ]);
    }

    private function createKnowledgeBasePositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 31,
        ], [
            'name_en'   => 'okb_manager',
            'name_fa'   => 'مدیر پایگاه دانش',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'okb_manager', 'media_manager', 'lms_reader']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 32,
        ], [
            'name_en'   => 'okb_editor',
            'name_fa'   => 'وایراستار پایگاه دانش',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'okb_editor', 'media_manager', 'lms_reader']),
        ]);
    }

    private function createPaymentPositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 29,
        ], [
            'name_en'   => 'financial_manager',
            'name_fa'   => 'مدیر مالی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'accounting_manager', 'media_manager', 'lms_reader', 'salesflow_reader']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 30,
        ], [
            'name_en'   => 'accountant',
            'name_fa'   => 'حسابدار',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'accounting_author', 'media_manager', 'lms_reader', 'salesflow_reader']),
        ]);
    }

    private function createMarketingPositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 20,
        ], [
            'name_en'   => 'marketing_manager',
            'name_fa'   => 'مدیر مارکتینگ',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'marketing_manager',
                'cms_supervisor',
                'shop_supervisor',
                'lms_author',
                'support_supervisor',
                'survey_supervisor',
                'seo_supervisor',
                'salesflow_editor',
                'bpms_supervisor',
                'portfolio_manager',
                'core_reader',
                'quiz_author',
                'shortlink_author',
                'user_author',
                'media_author',
                'notification_supervisor',
                'persona_author',
                'project_author',
                'utmlog_supervisor',
                'location_editor',
                'enrollment_editor',
                'banner_supervisor',
                'media_manager',
                'lms_reader'
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 21,
        ], [
            'name_en'   => 'marketing_expert',
            'name_fa'   => 'کارشناس مارکتینگ',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'salesflow_author',
                'cms_author',
                'core_reader',
                'shortlink_author',
                'media_author',
                'support_author',
                'marketing_author',
                'bpms_author',
                'banner_editor',
                'media_manager',
                'lms_reader'
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 22,
        ], [
            'name_en'   => 'sales_expert',
            'name_fa'   => 'کارشناس فروش',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'core_reader',
                'okb_author',
                'salesflow_author',
                'user_editor',
                'location_editor',
                'support_editor',
                'bpms_author',
                'media_manager',
                'lms_reader'
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 23,
        ], [
            'name_en'   => 'sales_manager',
            'name_fa'   => 'مدیر فروش',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'marketing_editor',
                'lms_reader',
                'enrollment_author',
                'support_supervisor',
                'salesflow_editor',
                'user_author',
                'bpms_supervisor',
                'core_reader',
                'media_author',
                'persona_reader',
                'location_editor',
                'notification_editor',
                'support_author',
                'media_manager',
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 24,
        ], [
            'name_en'   => 'copywriter',
            'name_fa'   => 'کپی رایتر',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'cms_editor',
                'pageeditor_editor',
                'support_editor',
                'media_manager',
                'comment_editor',
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 25,
        ], [
            'name_en'   => 'site_page_editor',
            'name_fa'   => 'ویرایشگر صفحات سایت',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'pageeditor_editor', 'media_manager', 'comment_editor']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 26,
        ], [
            'name_en'   => 'social_media_expert',
            'name_fa'   => 'کارشناس شبکه های اجتماعی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 27,
        ], [
            'name_en'   => 'crm_manager',
            'name_fa'   => 'مدیر crm',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'enrollment_author',
                'support_supervisor',
                'user_author',
                'bpms_supervisor',
                'core_reader',
                'media_author',
                'persona_reader',
                'location_editor',
                'support_author',
                'media_manager',
                'lms_reader',
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 28,
        ], [
            'name_en'   => 'crm_expert',
            'name_fa'   => 'کارشناس crm',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'core_reader',
                'okb_author',
                'user_editor',
                'location_editor',
                'support_editor',
                'bpms_author',
                'media_manager',
                'lms_reader',
                'salesflow_reader'
            ]),
        ]);
    }

    private function createHlmsPositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 17,
        ], [
            'name_en'   => 'hlms_educational_manager',
            'name_fa'   => 'مدیر آموزش (hlms)',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'hlms_manager',
                'support_author',
                'cms_author',
                'media_manager',
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 18,
        ], [
            'name_en'   => 'hlms_coach',
            'name_fa'   => 'کوچ آموزش (hlms)',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['hlms_supervisor', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 19,
        ], [
            'name_en'   => 'hlms_webmaster',
            'name_fa'   => 'وب‌مستر آموزش (hlms)',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['hlms_webmaster', 'media_manager']),
        ]);
    }

    private function createLmsPositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 9,
        ], [
            'name_en'   => 'teacher',
            'name_fa'   => 'مدرس',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'quiz_editor',
                'product_editor',
                'media_manager',
                'lms_editor'
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 10,
        ], [
            'name_en'   => 'senior_lms_support',
            'name_fa'   => 'پشتیبان ارشد آموزشی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'support_editor',
                'quiz_editor',
                'media_manager',
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 11,
        ], [
            'name_en'   => 'lms_support',
            'name_fa'   => 'پشتیبان آموزشی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'support_author',
                'quiz_editor',
                'media_manager',
                'lms_reader'
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 12,
        ], [
            'name_en'   => 'supportـsupervisor',
            'name_fa'   => 'سرپرست پشتیبانی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'support_supervisor',
                'quiz_editor',
                'media_manager',
                'lms_reader'
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 13,
        ], [
            'name_en'   => 'support_manager',
            'name_fa'   => 'مدیر پشتیبانی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'support_manager',
                'cms_author',
                'lms_editor',
                'quiz_editor',
                'faculty_editor',
                'media_manager',
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 14,
        ], [
            'name_en'   => 'educational_manager',
            'name_fa'   => 'مدیر آموزشی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'lms_manager',
                'support_author',
                'cms_author',
                'product_manager',
                'enrollment_manager',
                'assessment_manager',
                'quiz_editor',
                'faculty_editor',
                'media_manager',
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 15,
        ], [
            'name_en'   => 'qc_expert',
            'name_fa'   => 'کارشناس کنترل کیفیت',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'qc_editor', 'media_manager']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 16,
        ], [
            'name_en'   => 'talent_acquisition_expert',
            'name_fa'   => 'کارشناس استعدادیابی',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'media_manager']),
        ]);
    }

    private function createSeoPositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 6,
        ], [
            'name_en'   => 'graphic_expert',
            'name_fa'   => 'کارشناس گرافیک',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'media_manager', 'cms_editor']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 7,
        ], [
            'name_en'   => 'seo_manager',
            'name_fa'   => 'مدیر سئو',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'cms_manager',
                'support_editor',
                'pageeditor_editor',
                'media_manager',
                'comment_editor',
            ]),
        ]);

        Position::query()->updateOrCreate([
            'id' => 8,
        ], [
            'name_en'   => 'seo_expert',
            'name_fa'   => 'کارشناس سئو',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds([
                'okb_author',
                'cms_editor',
                'support_editor',
                'pageeditor_editor',
                'media_manager',
                'comment_editor',
            ]),
        ]);
    }

    private function createManagerPositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 1,
        ], [
            'name_en'   => 'manager',
            'name_fa'   => 'مدیر عامل',
            'is_hiring' => 0,
            'meta'      => '{"min_salary": 10000, "max_salary": 10000}',
            'roles'     => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::query()->updateOrCreate([
            'id' => 2,
        ], [
            'name_en'   => 'system_admin',
            'name_fa'   => 'ادمین سیستم',
            'is_hiring' => 0,
            'meta'      => '{"min_salary": 10000, "max_salary": 10000}',
            'roles'     => Role::where('level', RoleLevel::Manager)->pluck('id')->toArray(),
        ]);
    }

    private function createBlogPositions(): void
    {
        Position::query()->updateOrCreate([
            'id' => 3,
        ], [
            'name_en'   => 'content_manager',
            'name_fa'   => 'مدیر محتوا',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['cms_manager', 'core_editor', 'support_author', 'okb_author', 'survey_editor', 'portfolio_manager', 'media_manager', 'comment_supervisor']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 4,
        ], [
            'name_en'   => 'content_writer',
            'name_fa'   => 'نویسنده  مقالات',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'cms_author', 'media_manager', 'comment_editor', 'user_reader', 'core_reader', 'term_reader']),
        ]);

        Position::query()->updateOrCreate([
            'id' => 5,
        ], [
            'name_en'   => 'content_editor',
            'name_fa'   => 'ویراستار محتوا',
            'is_hiring' => 0,
            'hidden'    => false,
            'meta'      => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles'     => $this->getRoleIds(['okb_author', 'cms_editor', 'media_manager', 'comment_editor', 'user_reader', 'core_reader', 'term_reader']),
        ]);
    }

    private function prepareRoles(): void
    {
        $this->roles = Role::query()->get(['name_en', 'id']);
    }

    private function getRoleIds(array $roleName): array
    {
        return $this->roles->whereIn('name_en', $roleName)->pluck('id')->toArray();
    }
}
