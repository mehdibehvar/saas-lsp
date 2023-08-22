<?php

namespace App\Modules\Dashboard\Database\Seeders;

use App\Modules\Dashboard\Entities\Widget;
use Illuminate\Database\Seeder;

class WidgetTableSeeder extends Seeder
{
    public function run()
    {
        Widget::query()->firstOrCreate(['slug' => 'business-insight'], [
            'title' => 'بینش تجاری',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 1,
            'is_active' => 1,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'user-insight'], [
            'title' => 'فعالیت کاربر',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 2,
            'is_active' => 0,
        ]);

        Widget::query()->where('slug', '=', 'hlms-user-courses')->delete();

        Widget::query()->firstOrCreate(['slug' => 'collective-sales'], [
            'title' => 'فروش تجمیعی',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 4,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'crm-stats'], [
            'title' => 'پیگیری‌های crm',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 5,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'user-and-leads'], [
            'title' => 'کاربران و لیدها',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 6,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'lms-stats'], [
            'title' => 'آمار سیستم آموزشی',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 7,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'finance'], [
            'title' => 'گردش مالی',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 8,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'customer-sale-times'], [
            'title' => 'زمان خرید مشتری',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 9,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'support-stats'], [
            'title' => 'تاپیک‌های پشتیبانی',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 10,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'hlms-stats'], [
            'title' => 'داشبورد کاربری (HLMS)',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 10,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'lms-user-course'], [
            'title' => 'آخرین مشاهدات آموزشی',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 11,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'static-banner'], [
            'title' => 'بنر اول',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 0,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'swiper-banner'], [
            'title' => 'بنر دوم',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 0,
            'is_active' => 0,
        ]);

        Widget::query()->firstOrCreate(['slug' => 'support-summary'], [
            'title' => 'آخرین تیکت های پشتیبانی',
            'allowed_roles' => "[]",
            'allowed_users' => "[]",
            'required_modules' => "[]",
            'order' => 3,
            'is_active' => 0,
        ]);
    }
}
