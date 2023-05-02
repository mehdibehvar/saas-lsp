<?php

namespace Database\Seeders;

use App\Core\Access\Entities\Role;
use App\Core\Access\Enums\RoleLevel;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    private Collection $roles;

    public function __construct()
    {
        $this->roles = Role::all();
    }

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // blog
        Position::firstOrCreate(['name_en' => 'content_manager'], [
            'name_fa' => 'مدیر محتوا',
            'name_en' => 'content_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => $this->getRoleIds(['cms_editor', 'lms_editor']),
        ]);

        Position::firstOrCreate(['name_en' => 'writer'], [
            'name_fa' => 'نویسنده',
            'name_en' => 'writer',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'content_editor'], [
            'name_fa' => 'ویراستار محتوا',
            'name_en' => 'content_editor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);


        Position::firstOrCreate(['name_en' => 'graphic_expert'], [
            'name_fa' => 'کارشناس گرافیک',
            'name_en' => 'graphic_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'seo_manager'], [
            'name_fa' => 'مدیر سئو',
            'name_en' => 'seo_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'seo_expert'], [
            'name_fa' => 'کارشناس سئو',
            'name_en' => 'seo_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        // lms
        Position::firstOrCreate(['name_en' => 'teacher'], [
            'name_fa' => 'مدرس',
            'name_en' => 'teacher',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'senior_educational_support'], [
            'name_fa' => 'پشتیبان ارشد آموزشی',
            'name_en' => 'senior_educational_support',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'educational_support'], [
            'name_fa' => 'پشتیبان آموزشی',
            'name_en' => 'educational_support',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'supportـsupervisor'], [
            'name_fa' => 'سرپرست پشتیبانی',
            'name_en' => 'supportـsupervisor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'educational_manager'], [
            'name_fa' => 'مدیر آموزشی',
            'name_en' => 'educational_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'support_manager'], [
            'name_fa' => 'مدیر پشتیبانی',
            'name_en' => 'support_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'quality_control_expert'], [
            'name_fa' => 'کارشناس کنترل کیفیت',
            'name_en' => 'quality_control_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'talent_search_expert'], [
            'name_fa' => 'کارشناس استعدادیابی',
            'name_en' => 'talent_search_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        // marketing
        Position::firstOrCreate(['name_en' => 'marketing_manager'], [
            'name_fa' => 'مدیر مارکتینگ',
            'name_en' => 'marketing_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'copywriter'], [
            'name_fa' => 'کپی رایتر',
            'name_en' => 'copywriter',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'site_page_editor'], [
            'name_fa' => 'ویرایشگر صفحات سایت',
            'name_en' => 'site_page_editor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'marketing_expert'], [
            'name_fa' => 'کارشناس مارکتینگ',
            'name_en' => 'marketing_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'social_media_expert'], [
            'name_fa' => 'کارشناس شبکه های اجتماعی',
            'name_en' => 'social_media_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'sales_Expert'], [
            'name_fa' => 'گارشناس فروش',
            'name_en' => 'sales_Expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'sales_manager'], [
            'name_fa' => 'مدیر فروش',
            'name_en' => 'sales_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'crm_manager'], [
            'name_fa' => 'مدیر crm',
            'name_en' => 'crm_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'crm_expert'], [
            'name_fa' => 'کارشناس crm',
            'name_en' => 'crm_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        // payment
        Position::firstOrCreate(['name_en' => 'financial_expert'], [
            'name_fa' => 'کارشناس مالی',
            'name_en' => 'financial_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'accountant'], [
            'name_fa' => 'کارشناس حسابداری',
            'name_en' => 'accountant',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'financial_manager'], [
            'name_fa' => 'مدیر مالی',
            'name_en' => 'financial_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        // knowledge base
        Position::firstOrCreate(['name_en' => 'knowledge_base_manager'], [
            'name_fa' => 'مدیر پایگاه دانش',
            'name_en' => 'knowledge_base_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'knowledge_base_editor'], [
            'name_fa' => 'وایراستار پایگاه دانش',
            'name_en' => 'knowledge_base_editor',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        // human resources
        Position::firstOrCreate(['name_en' => 'human_resources_manager'], [
            'name_fa' => 'مدیر منابع انسانی',
            'name_en' => 'human_resources_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'director_of_public_relations'], [
            'name_fa' => 'مدیر روابط عمومی',
            'name_en' => 'director_of_public_relations',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'public_relations_expert'], [
            'name_fa' => 'کارشناس روابط عمومی',
            'name_en' => 'public_relations_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'human_resources_expert'], [
            'name_fa' => 'کارشناس منابع انسانی',
            'name_en' => 'human_resources_expert',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        // processes
        Position::firstOrCreate(['name_en' => 'processes_manager'], [
            'name_fa' => 'مدیر فرایند',
            'name_en' => 'processes_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Position::firstOrCreate(['name_en' => 'task_manager'], [
            'name_fa' => 'تسک منیجر',
            'name_en' => 'task_manager',
            'is_hiring' => 0,
            'hidden' => false,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);
    }

    public function getRoleIds(array $roleName): array
    {
        return $this->roles->whereIn('name_en', $roleName)->pluck('id')->toArray();
    }
}
