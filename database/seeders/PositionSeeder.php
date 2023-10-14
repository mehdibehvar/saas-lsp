<?php

namespace Database\Seeders;

use App\Core\Access\Entities\Role;
use App\Core\Access\Enums\RoleLevel;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class PositionSeeder extends Seeder
{
    private Collection $roles;

    public function run()
    {
        $this->prepareRoles();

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

//        Artisan::call('employees:update-permission');
    }

    private function createProcessPositions(): void
    {
        Position::query()->updateOrCreate(['id' => 37, 'name_en' => 'business_process_manager'], [
            'name_fa' => 'مدیر فرایند',
            'name_en' => 'business_process_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'bpm_manager']),
        ]);

        Position::query()->updateOrCreate(['id' => 38, 'name_en' => 'task_manager'], [
            'name_fa' => 'تسک منیجر',
            'name_en' => 'task_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'bpm_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 39, 'name_en' => 'slanderer'], [
            'name_fa' => 'تنخواه گردان',
            'name_en' => 'slanderer',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['accounting_author', 'okb_author']),
        ]);

        Position::query()->updateOrCreate(['id' => 40, 'name_en' => 'employee'], [
            'name_fa' => 'کارمند سازمان',
            'name_en' => 'employee',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['no_access']),
        ]);

        Position::query()->updateOrCreate(['id' => 41, 'name_en' => 'user'], [
            'name_fa' => 'کاربر عادی',
            'name_en' => 'user',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['no_access']),
        ]);

        Position::query()
            ->where('name_fa', '=', 'برنامه نویس')
            ->where('name_en', '=', 'user')
            ->delete();

        Position::query()->updateOrCreate(['id' => 43, 'name_en' => 'developer'], [
            'name_fa' => 'برنامه نویس',
            'name_en' => 'developer',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['no_access']),
        ]);

        Position::query()->updateOrCreate(['id' => 44, 'name_en' => 'dev_team_lead'], [
            'name_fa' => 'مدیر تیم برنامه نویسی',
            'name_en' => 'dev_team_lead',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['platform_supervisor']),
        ]);

        Position::query()->updateOrCreate(['id' => 45, 'name_en' => 'user_manager'], [
            'name_fa' => 'مدیر کاربران',
            'name_en' => 'user_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['user_supervisor']),
        ]);
    }

    private function createHumanResourcePositions(): void
    {
        Position::query()->updateOrCreate(['id' => 33, 'name_en' => 'hr_manager'], [
            'name_fa' => 'مدیر منابع انسانی',
            'name_en' => 'hr_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'hr_manager']),
        ]);

        Position::query()->updateOrCreate(['id' => 34, 'name_en' => 'hr_expert'], [
            'name_fa' => 'کارشناس منابع انسانی',
            'name_en' => 'hr_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'hr_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 35, 'name_en' => 'pr_manager'], [
            'name_fa' => 'مدیر روابط عمومی',
            'name_en' => 'pr_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author']),
        ]);

        Position::query()->updateOrCreate(['id' => 36, 'name_en' => 'pr_expert'], [
            'name_fa' => 'کارشناس روابط عمومی',
            'name_en' => 'pr_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author']),
        ]);
    }

    private function createKnowledgeBasePositions(): void
    {
        Position::query()->updateOrCreate(['id' => 31, 'name_en' => 'okb_manager'], [
            'name_fa' => 'مدیر پایگاه دانش',
            'name_en' => 'okb_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'okb_manager']),
        ]);

        Position::query()->updateOrCreate(['id' => 32, 'name_en' => 'okb_editor'], [
            'name_fa' => 'وایراستار پایگاه دانش',
            'name_en' => 'okb_editor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'okb_editor']),
        ]);
    }

    private function createPaymentPositions(): void
    {
        Position::query()->updateOrCreate(['id' => 29, 'name_en' => 'financial_manager'], [
            'name_fa' => 'مدیر مالی',
            'name_en' => 'financial_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'accounting_manager']),
        ]);

        Position::query()->updateOrCreate(['id' => 30, 'name_en' => 'accountant'], [
            'name_fa' => 'حسابدار',
            'name_en' => 'accountant',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'accounting_author']),
        ]);
    }

    private function createMarketingPositions(): void
    {
        Position::query()->updateOrCreate(['id' => 20, 'name_en' => 'marketing_manager'], [
            'name_fa' => 'مدیر مارکتینگ',
            'name_en' => 'marketing_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'marketing_manager', 'cms_supervisor', 'lms_author', 'support_supervisor', 'survey_supervisor', 'salesflow_editor', 'crm_manager']),
        ]);

        Position::query()->updateOrCreate(['id' => 21, 'name_en' => 'marketing_expert'], [
            'name_fa' => 'کارشناس مارکتینگ',
            'name_en' => 'marketing_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'salesflow_author']),
        ]);

        Position::query()->updateOrCreate(['id' => 22, 'name_en' => 'sales_expert'], [
            'name_fa' => 'کارشناس فروش',
            'name_en' => 'sales_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'salesflow_author']),
        ]);

        Position::query()->updateOrCreate(['id' => 23, 'name_en' => 'sales_manager'], [
            'name_fa' => 'مدیر فروش',
            'name_en' => 'sales_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'marketing_editor', 'cms_supervisor', 'lms_author', 'support_supervisor', 'survey_supervisor', 'salesflow_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 24, 'name_en' => 'copywriter'], [
            'name_fa' => 'کپی رایتر',
            'name_en' => 'copywriter',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_editor', 'pageeditor_editor', 'support_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 25, 'name_en' => 'site_page_editor'], [
            'name_fa' => 'ویرایشگر صفحات سایت',
            'name_en' => 'site_page_editor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'pageeditor_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 26, 'name_en' => 'social_media_expert'], [
            'name_fa' => 'کارشناس شبکه های اجتماعی',
            'name_en' => 'social_media_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author']),
        ]);

        Position::query()->updateOrCreate(['id' => 27, 'name_en' => 'crm_manager'], [
            'name_fa' => 'مدیر crm',
            'name_en' => 'crm_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'salesflow_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 28, 'name_en' => 'crm_expert'], [
            'name_fa' => 'کارشناس crm',
            'name_en' => 'crm_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'crm_author', 'salesflow_author', 'cart_editor']),
        ]);
    }

    private function createHlmsPositions(): void
    {
        Position::query()->updateOrCreate(['id' => 17, 'name_en' => 'hlms_educational_manager'], [
            'name_fa' => 'مدیر آموزش (hlms)',
            'name_en' => 'hlms_educational_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'hlms_manager', 'support_author', 'cms_author']),
        ]);

        Position::query()->updateOrCreate(['id' => 18, 'name_en' => 'hlms_coach'], [
            'name_fa' => 'کوچ آموزش (hlms)',
            'name_en' => 'hlms_coach',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['hlms_supervisor']),
        ]);

        Position::query()->updateOrCreate(['id' => 19, 'name_en' => 'hlms_webmaster'], [
            'name_fa' => 'وب‌مستر آموزش (hlms)',
            'name_en' => 'hlms_webmaster',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['hlms_webmaster']),
        ]);
    }

    private function createLmsPositions(): void
    {
        Position::query()->updateOrCreate(['id' => 9, 'name_en' => 'teacher'], [
            'name_fa' => 'مدرس',
            'name_en' => 'teacher',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['no_access']),
        ]);

        Position::query()->updateOrCreate(['id' => 10, 'name_en' => 'senior_lms_support'], [
            'name_fa' => 'پشتیبان ارشد آموزشی',
            'name_en' => 'senior_lms_support',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'support_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 11, 'name_en' => 'lms_support'], [
            'name_fa' => 'پشتیبان آموزشی',
            'name_en' => 'lms_support',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'support_author']),
        ]);

        Position::query()->updateOrCreate(['id' => 12, 'name_en' => 'supportـsupervisor'], [
            'name_fa' => 'سرپرست پشتیبانی',
            'name_en' => 'supportـsupervisor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'support_supervisor']),
        ]);

        Position::query()->updateOrCreate(['id' => 13, 'name_en' => 'support_manager'], [
            'name_fa' => 'مدیر پشتیبانی',
            'name_en' => 'support_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'support_manager', 'cms_author', 'lms_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 14, 'name_en' => 'educational_manager'], [
            'name_fa' => 'مدیر آموزشی',
            'name_en' => 'educational_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'lms_manager', 'support_author', 'cms_author', 'product_manager', 'enrollment_manager', 'assessment_manager']),
        ]);

        Position::query()->updateOrCreate(['id' => 15, 'name_en' => 'qc_expert'], [
            'name_fa' => 'کارشناس کنترل کیفیت',
            'name_en' => 'qc_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'qc_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 16, 'name_en' => 'talent_acquisition_expert'], [
            'name_fa' => 'کارشناس استعدادیابی',
            'name_en' => 'talent_acquisition_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author']),
        ]);
    }

    private function createSeoPositions(): void
    {
        Position::query()->updateOrCreate(['id' => 6, 'name_en' => 'graphic_expert'], [
            'name_fa' => 'کارشناس گرافیک',
            'name_en' => 'graphic_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author']),
        ]);

        Position::query()->updateOrCreate(['id' => 7, 'name_en' => 'seo_manager'], [
            'name_fa' => 'مدیر سئو',
            'name_en' => 'seo_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_manager', 'support_editor', 'pageeditor_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 8, 'name_en' => 'seo_expert'], [
            'name_fa' => 'کارشناس سئو',
            'name_en' => 'seo_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_editor', 'support_editor', 'pageeditor_editor']),
        ]);
    }

    private function createManagerPositions(): void
    {
        Position::query()->updateOrCreate(['id' => 1, 'name_en' => 'manager'], [
            'name_fa' => 'مدیر عامل',
            'name_en' => 'manager',
            'is_hiring' => 0,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::query()->updateOrCreate(['id' => 2, 'name_en' => 'system_admin'], [
            'name_fa' => 'ادمین سیستم',
            'name_en' => 'system_admin',
            'is_hiring' => 0,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->pluck('id')->toArray(),
        ]);
    }

    private function createBlogPositions(): void
    {
        Position::query()->updateOrCreate(['id' => 3, 'name_en' => 'content_manager'], [
            'name_fa' => 'مدیر محتوا',
            'name_en' => 'content_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['cms_manager', 'core_editor', 'support_author', 'okb_author', 'survey_editor']),
        ]);

        Position::query()->updateOrCreate(['id' => 4, 'name_en' => 'content_writer'], [
            'name_fa' => 'نویسنده مقالات',
            'name_en' => 'content_writer',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_author']),
        ]);

        Position::query()->updateOrCreate(['id' => 5, 'name_en' => 'content_editor'], [
            'name_fa' => 'ویراستار محتوا',
            'name_en' => 'content_editor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_editor']),
        ]);
    }

    private function prepareRoles(): void
    {
        Role::query()->updateOrCreate(['name_en' => 'no_access'], [
            'permissions' => [],
            'level' => RoleLevel::Reader,
        ]);

        $this->roles = Role::query()->get(['name_en', 'id']);
    }

    private function getRoleIds(array $roleName): array
    {
        return $this->roles->whereIn('name_en', $roleName)->pluck('id')->toArray();
    }
}
