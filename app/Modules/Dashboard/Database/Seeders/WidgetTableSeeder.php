<?php

namespace App\Modules\Dashboard\Database\Seeders;

use App\Modules\Dashboard\Entities\Widget;
use Illuminate\Database\Seeder;

class WidgetTableSeeder extends Seeder
{
    public function run()
    {
        Widget::query()->updateOrCreate(['slug' => 'static-banner'], [
            'title' => 'جایگاه بنر اول',
            'allowed_roles' => ['user', 'employee'],
            'allowed_users' => [],
            'required_modules' => ['marketing'],
            'order' => 0,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/static-banner.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'swiper-banner'], [
            'title' => 'جایگاه بنر دوم',
            'allowed_roles' => ['user', 'employee'],
            'allowed_users' => [],
            'required_modules' => ['marketing'],
            'order' => 0,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/swiper-banner.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'business-insight'], [
            'title' => 'بینش تجاری',
            'allowed_roles' => ['platform_owner', 'manager', 'marketing_manager'],
            'allowed_users' => [],
            'required_modules' => [],
            'order' => 1,
            'is_active' => 1,
            'payload' => ['thumbnail' => asset('img/widget-manager/business-insight.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'user-insight'], [
            'title' => 'فعالیت کاربر',
            'allowed_roles' => [],
            'allowed_users' => [],
            'required_modules' => [],
            'order' => 2,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/user-insight.png')],
        ]);

        Widget::query()->where('slug', '=', 'hlms-user-courses')->delete();

        Widget::query()->updateOrCreate(['slug' => 'support-summary'], [
            'title' => 'آخرین تیکت های پشتیبانی',
            'allowed_roles' => [],
            'allowed_users' => [],
            'required_modules' => [],
            'order' => 3,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/support-summary.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'collective-sales'], [
            'title' => 'فروش تجمیعی',
            'allowed_roles' => ['platform_owner', 'marketing_manager', 'sales_manager', 'manager'],
            'allowed_users' => [],
            'required_modules' => [],
            'order' => 4,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/collective-sales.jpeg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'crm-stats'], [
            'title' => 'پیگیری‌های crm',
            'allowed_roles' => [
                'platform_owner', 'crm_manager', 'support_manager',
                'seo_manager', 'marketing_manager',
                'marketing_manager', 'manager',
            ],
            'allowed_users' => [],
            'required_modules' => ['crm'],
            'order' => 5,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/crm-stats.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'user-and-leads'], [
            'title' => 'کاربران و لیدها',
            'allowed_roles' => [],
            'allowed_users' => [],
            'required_modules' => [],
            'order' => 6,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/user-and-leads.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'lms-stats'], [
            'title' => 'آمار سیستم آموزشی',
            'allowed_roles' => ['platform_owner', 'marketing_manager', 'manager', 'educational_manager'],
            'allowed_users' => [],
            'required_modules' => ['lms|hlms'],
            'order' => 7,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/lms-stats.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'finance'], [
            'title' => 'گردش مالی',
            'allowed_roles' => ['platform_owner', 'marketing_manager', 'manager', 'financial_manager'],
            'allowed_users' => [],
            'required_modules' => ['salesflow'],
            'order' => 8,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/finance.jpeg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'customer-sale-times'], [
            'title' => 'زمان خرید مشتری',
            'allowed_roles' => ['platform_owner', 'marketing_manager', 'manager'],
            'allowed_users' => [],
            'required_modules' => ['salesflow'],
            'order' => 9,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/customer-sale-times.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'support-stats'], [
            'title' => 'تاپیک‌های پشتیبانی',
            'allowed_roles' => ['platform_owner', 'marketing_manager', 'manager', 'support_manager'],
            'allowed_users' => [],
            'required_modules' => ['support'],
            'order' => 10,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/support-stats.avif')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'hlms-stats'], [
            'title' => 'داشبورد کاربری (HLMS)',
            'allowed_roles' => [],
            'allowed_users' => [],
            'required_modules' => ['hlms'],
            'order' => 10,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'lms-user-course'], [
            'title' => 'آخرین مشاهدات آموزشی',
            'allowed_roles' => [],
            'allowed_users' => [],
            'required_modules' => [],
            'order' => 11,
            'is_active' => 0,
            'payload' => ['thumbnail' => asset('img/widget-manager/lms-user-course.jpeg')],
        ]);
    }
}
