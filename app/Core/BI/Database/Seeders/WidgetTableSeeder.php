<?php

namespace App\Core\BI\Database\Seeders;

use App\Core\BI\Entities\Widget;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Vite;

class WidgetTableSeeder extends Seeder
{
    public function run()
    {
        Widget::query()->updateOrCreate(['slug' => 'sales-boxes'], [
            'title' => 'باکس‌های آمار فروش',
            'required_modules' => ['core', 'user', 'salesflow', 'payment'],
            'order' => 1,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/sales-boxes.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'sales-chart'], [
            'title' => 'آمار فروش',
            'required_modules' => ['core', 'user', 'lms', 'enrollment', 'accounting'],
            'order' => 2,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/turnover.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'course-sales-chart'], [
            'title' => 'آمار فروش تفکیکی دوره‌ها',
            'required_modules' => ['lms', 'product', 'enrollment', 'accounting', 'qc'],
            'order' => 3,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/turnover.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'teacher-boxes'], [
            'title' => 'آمار کلی مدرس',
            'required_modules' => ['lms', 'product', 'enrollment', 'support', 'qc', 'accounting'],
            'order' => 4,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/turnover.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'teacher-sales-chart'], [
            'title' => 'آمار فروش ماهانه',
            'required_modules' => ['lms', 'product', 'enrollment', 'accounting'],
            'order' => 5,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/turnover.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'teacher-courses'], [
            'title' => 'دوره‌های مدرس',
            'required_modules' => ['lms', 'product'],
            'order' => 6,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'teacher-course-sales-chart'], [
            'title' => 'آمار فروش دوره‌های مدرس',
            'required_modules' => ['lms', 'product', 'enrollment', 'accounting'],
            'order' => 7,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'teacher-sales-boxes'], [
            'title' => 'باکس‌های جزییات فروش مدرس',
            'required_modules' => ['lms', 'product', 'accounting'],
            'order' => 8,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'teacher-sales-lists'], [
            'title' => 'لیست جزییات فروش مدرس',
            'required_modules' => ['lms', 'product', 'accounting'],
            'order' => 9,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'teacher-static-text'], [
            'title' => 'متن استاتیک در داشبورد مدرس',
            'required_modules' => [],
            'order' => 10,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/static-banner.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'teacher-filter'], [
            'title' => 'فیلتر در داشبورد مدرس',
            'required_modules' => [],
            'order' => 11,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/static-banner.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'mentor-boxes'], [
            'title' => 'آمار کلی منتور',
            'required_modules' => [],
            'order' => 12,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/static-banner.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'mentor-topic-lists'], [
            'title' => 'لیست تاپیک‌های منتور',
            'required_modules' => [],
            'order' => 13,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/static-banner.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'mentor-activities-chart'], [
            'title' => 'فعالیت زمانی منتور',
            'required_modules' => [],
            'order' => 14,
            'is_active' => 1,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/static-banner.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'static-banner'], [
            'title' => 'جایگاه بنر اول',
            'required_modules' => ['marketing'],
            'order' => 0,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/static-banner.jpg')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'swiper-banner'], [
            'title' => 'جایگاه بنر دوم',
            'required_modules' => ['marketing'],
            'order' => 0,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/swiper-banner.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'user-insight'], [
            'title' => 'فعالیت کاربر',
            'required_modules' => ['lms', 'enrollment', 'support', 'comment'],
            'order' => 2,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/user-dashboard.png')],
        ]);

        Widget::query()->where('slug', '=', 'business-insight')->delete();
        Widget::query()->where('slug', '=', 'hlms-user-courses')->delete();

        Widget::query()->updateOrCreate(['slug' => 'lms-user-course'], [
            'title' => 'دوره های من',
            'required_modules' => ['lms', 'enrollment'],
            'order' => 2,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/my-course.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'support-summary'], [
            'title' => 'آخرین تیکت های پشتیبانی',
            'required_modules' => [],
            'order' => 3,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/latest-support-tickets.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'collective-sales'], [
            'title' => 'فروش تجمیعی',
            'required_modules' => [],
            'order' => 4,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/collective-sale.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'crm-stats'], [
            'title' => 'پیگیری‌های crm',
            'required_modules' => ['crm'],
            'order' => 5,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/crm-follow-ups.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'user-and-leads'], [
            'title' => 'کاربران و لیدها',
            'required_modules' => [],
            'order' => 6,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/users-and-leads.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'lms-stats'], [
            'title' => 'آمار سیستم آموزشی',
            'required_modules' => ['lms|hlms'],
            'order' => 7,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/education-system-statistics.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'finance'], [
            'title' => 'گردش مالی',
            'required_modules' => ['salesflow'],
            'order' => 8,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/turnover.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'customer-sale-times'], [
            'title' => 'زمان خرید مشتری',
            'required_modules' => ['salesflow'],
            'order' => 9,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/customer-purchase-time.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'support-stats'], [
            'title' => 'آمار پشتیبانی',
            'required_modules' => ['support'],
            'order' => 10,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/support-statistics.png')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'hlms-stats'], [
            'title' => 'داشبورد کاربری (HLMS)',
            'required_modules' => ['hlms'],
            'order' => 10,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->where('slug', 'lead-boxes')->update(['slug' => 'lms-sale-lead-boxes']);
        Widget::query()->updateOrCreate(['slug' => 'lms-sale-lead-boxes'], [
            'title' => 'باکس‌های لیدهای فروش',
            'required_modules' => ['bpms'],
            'order' => 11,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'lms-sale-lead-courses'], [
            'title' => 'لیدهای دوره‌ها',
            'required_modules' => ['bpms'],
            'order' => 11,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'lms-sale-team-stats'], [
            'title' => 'ارزیابی تیم فروش اموزش',
            'required_modules' => ['bpms'],
            'order' => 11,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'crm-timeline'], [
            'title' => 'مانیتورینگ فروش CRM',
            'required_modules' => ['bpms'],
            'order' => 11,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);

        Widget::query()->updateOrCreate(['slug' => 'app-install-boxes'], [
            'title' => 'آمار نصب اپلیکیشن',
            'required_modules' => [],
            'order' => 11,
            'is_active' => 0,
            'payload' => ['thumbnail' => Vite::asset('resources/assets/img/widget-manager/hlms-stats.webp')],
        ]);
    }
}
