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

    public function __construct()
    {
        $this->roles = Role::query()->get(['name_en', 'id']);
    }

    public function run()
    {
        Position::query()->updateOrCreate(['name_en' => 'manager'], [
            'name_fa' => 'مدیر عامل',
            'name_en' => 'manager',
            'is_hiring' => 0,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'system_admin'], [
            'name_fa' => 'ادمین سیستم',
            'name_en' => 'system_admin',
            'is_hiring' => 0,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->pluck('id')->toArray(),
        ]);

        // blog
        Position::query()->updateOrCreate(['name_en' => 'content_manager'], [
            'name_fa' => 'مدیر محتوا',
            'name_en' => 'content_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['cms_manager', 'core_editor', 'support_author', 'okb_author', 'survey_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'content_writer'], [
            'name_fa' => 'نویسنده مقالات',
            'name_en' => 'content_writer',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_author']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'content_editor'], [
            'name_fa' => 'ویراستار محتوا',
            'name_en' => 'content_editor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_editor']),
        ]);


        Position::query()->updateOrCreate(['name_en' => 'graphic_expert'], [
            'name_fa' => 'کارشناس گرافیک',
            'name_en' => 'graphic_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_reader', 'lms_reader', 'shop_reader']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'seo_manager'], [
            'name_fa' => 'مدیر سئو',
            'name_en' => 'seo_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_manager', 'support_editor', 'lms_reader', 'shop_reader', 'pageeditor_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'seo_expert'], [
            'name_fa' => 'کارشناس سئو',
            'name_en' => 'seo_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_editor', 'support_editor', 'lms_reader', 'shop_reader', 'pageeditor_editor']),
        ]);

        // lms
        Position::query()->updateOrCreate(['name_en' => 'teacher'], [
            'name_fa' => 'مدرس',
            'name_en' => 'teacher',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => null,
        ]);

        Position::query()->updateOrCreate(['name_en' => 'senior_lms_support'], [
            'name_fa' => 'پشتیبان ارشد آموزشی',
            'name_en' => 'senior_lms_support',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'support_editor', 'cms_reader']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'lms_support'], [
            'name_fa' => 'پشتیبان آموزشی',
            'name_en' => 'lms_support',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'support_author', 'cms_reader']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'supportـsupervisor'], [
            'name_fa' => 'سرپرست پشتیبانی',
            'name_en' => 'supportـsupervisor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'support_supervisor', 'cms_reader']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'support_manager'], [
            'name_fa' => 'مدیر پشتیبانی',
            'name_en' => 'support_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'support_manager', 'cms_author', 'lms_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'educational_manager'], [
            'name_fa' => 'مدیر آموزشی',
            'name_en' => 'educational_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'lms_manager', 'support_author', 'cms_author', 'product_manager', 'enrollment_manager', 'assessment_manager']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'qc_expert'], [
            'name_fa' => 'کارشناس کنترل کیفیت',
            'name_en' => 'qc_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'lms_reader', 'qc_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'talent_acquisition_expert'], [
            'name_fa' => 'کارشناس استعدادیابی',
            'name_en' => 'talent_acquisition_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'lms_reader']),
        ]);

        // hlms
        Position::query()->updateOrCreate(['name_en' => 'hlms_educational_manager'], [
            'name_fa' => 'مدیر آموزش (hlms)',
            'name_en' => 'hlms_educational_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'hlms_manager', 'support_author', 'cms_author']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'hlms_coach'], [
            'name_fa' => 'کوچ آموزش (hlms)',
            'name_en' => 'hlms_coach',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['hlms_supervisor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'hlms_webmaster'], [
            'name_fa' => 'وب‌مستر آموزش (hlms)',
            'name_en' => 'hlms_webmaster',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['hlms_webmaster']),
        ]);

        // marketing
        Position::query()->updateOrCreate(['name_en' => 'marketing_manager'], [
            'name_fa' => 'مدیر مارکتینگ',
            'name_en' => 'marketing_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'marketing_manager', 'cms_supervisor', 'lms_author', 'support_supervisor', 'survey_supervisor', 'salesflow_editor', 'crm_manager']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'marketing_expert'], [
            'name_fa' => 'کارشناس مارکتینگ',
            'name_en' => 'marketing_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'marketing_reader', 'cms_reader', 'lms_reader', 'support_reader', 'salesflow_author']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'sales_expert'], [
            'name_fa' => 'کارشناس فروش',
            'name_en' => 'sales_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_reader', 'lms_reader', 'support_reader', 'salesflow_author']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'sales_manager'], [
            'name_fa' => 'مدیر فروش',
            'name_en' => 'sales_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'marketing_editor', 'cms_supervisor', 'lms_author', 'support_supervisor', 'survey_supervisor', 'salesflow_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'copywriter'], [
            'name_fa' => 'کپی رایتر',
            'name_en' => 'copywriter',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_editor', 'pageeditor_editor', 'support_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'site_page_editor'], [
            'name_fa' => 'ویرایشگر صفحات سایت',
            'name_en' => 'site_page_editor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'pageeditor_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'social_media_expert'], [
            'name_fa' => 'کارشناس شبکه های اجتماعی',
            'name_en' => 'social_media_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_reader']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'crm_manager'], [
            'name_fa' => 'مدیر crm',
            'name_en' => 'crm_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'cms_reader', 'support_reader', 'lms_reader', 'salesflow_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'crm_expert'], [
            'name_fa' => 'کارشناس crm',
            'name_en' => 'crm_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'support_reader', 'crm_author', 'salesflow_author', 'cart_editor']),
        ]);

        // payment
        Position::query()->updateOrCreate(['name_en' => 'financial_manager'], [
            'name_fa' => 'مدیر مالی',
            'name_en' => 'financial_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'accounting_manager']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'accountant'], [
            'name_fa' => 'حسابدار',
            'name_en' => 'accountant',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'accounting_author']),
        ]);

        // knowledge base
        Position::query()->updateOrCreate(['name_en' => 'okb_manager'], [
            'name_fa' => 'مدیر پایگاه دانش',
            'name_en' => 'okb_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'okb_manager']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'okb_editor'], [
            'name_fa' => 'وایراستار پایگاه دانش',
            'name_en' => 'okb_editor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'okb_editor']),
        ]);

        // human resources
        Position::query()->updateOrCreate(['name_en' => 'hr_manager'], [
            'name_fa' => 'مدیر منابع انسانی',
            'name_en' => 'hr_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'hr_manager']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'hr_expert'], [
            'name_fa' => 'کارشناس منابع انسانی',
            'name_en' => 'hr_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'hr_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'pr_manager'], [
            'name_fa' => 'مدیر روابط عمومی',
            'name_en' => 'pr_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'pr_expert'], [
            'name_fa' => 'کارشناس روابط عمومی',
            'name_en' => 'pr_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author']),
        ]);

        // processes
        Position::query()->updateOrCreate(['name_en' => 'business_process_manager'], [
            'name_fa' => 'مدیر فرایند',
            'name_en' => 'business_process_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'bpm_manager']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'task_manager'], [
            'name_fa' => 'تسک منیجر',
            'name_en' => 'task_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 1000000, "max_salary": 90000000}',
            'roles' => $this->getRoleIds(['okb_author', 'bpm_editor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'slanderer'], [
            'name_fa' => 'تنخواه گردان',
            'name_en' => 'slanderer',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['accounting_author', 'okb_author']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'employee'], [
            'name_fa' => 'کارمند سازمان',
            'name_en' => 'employee',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds([]),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'user'], [
            'name_fa' => 'کاربر عادی',
            'name_en' => 'user',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds([]),
        ]);

        Position::query()
            ->where('name_fa', '=', 'برنامه نویس')
            ->where('name_en', '=', 'user')
            ->delete();

        Position::query()->updateOrCreate(['name_en' => 'developer'], [
            'name_fa' => 'برنامه نویس',
            'name_en' => 'developer',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['platform_reader']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'dev_team_lead'], [
            'name_fa' => 'مدیر تیم برنامه نویسی',
            'name_en' => 'dev_team_lead',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['platform_supervisor']),
        ]);

        Position::query()->updateOrCreate(['name_en' => 'user_manager'], [
            'name_fa' => 'مدیر کاربران',
            'name_en' => 'user_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 0, "max_salary": 0}',
            'roles' => $this->getRoleIds(['core_reader', 'user_supervisor']),
        ]);

        Artisan::call('employees:update-permission');
    }

    public function getRoleIds(array $roleName): array
    {
        return $this->roles->whereIn('name_en', $roleName)->pluck('id')->toArray();
    }
}
