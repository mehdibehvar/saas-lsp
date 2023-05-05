<?php

use App\Core\Access\Enums\RoleLevel;

return [
    "داشبورد" => [
        ["module" => 'core'],

        ["icon" => "si-user-r", "title" => "کاربران", "url" => route('core.user.list'), 'sub_module' => 'user', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-shield-r", "title" => "نقش ها", "url" => route('core.role.list'), 'sub_module' => 'access', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-folder-r", "title" => "فایل منیجر", "url" => route('core.file.manager.list'), 'min_access' => RoleLevel::Reader],
        ["icon" => "si-webcam-r", "title" => "جلسات", "url" => route('core.meet.list'), 'min_access' => RoleLevel::Reader],
        ["icon" => "si-user-square-r", "title" => "پرسونا", "url" => route('core.persona.list'), 'sub_module' => 'persona', 'min_access' => RoleLevel::Supervisor],
        ["icon" => "si-monitor-r", "title" => "اکشن لاگ", "url" => route('core.action.log.list'), 'sub_module' => 'actionlog', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-link-2-r", "title" => "لینک شورتنر", "url" => route('core.shortlinks.list'), 'sub_module' => 'shortlink', 'min_access' => RoleLevel::Reader],
        ["icon" => "si-calendar-note-r", "title" => "تقویم کاری", "url" => route('core.work.calendar'), 'min_access' => RoleLevel::Editor],
        ["icon" => "si-map-view-r", "title" => "آدرس ها", "url" => route('core.location.address.list'), 'min_access' => RoleLevel::Manager],
        ["icon" => "si-credit-card-r", "title" => "حساب های بانکی", "url" => route('core.bank.account.list'), 'min_access' => RoleLevel::Manager],
        ["icon" => "si-calendar-dates-r", "title" => "wp importer", "url" => route('core.wp.importer'), 'sub_module' => 'wpimporter', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-megaphone-r", "title" => "اطلاع رسانی", "url" => route('core.notificationMessage.list'), 'sub_module' => 'notification', 'min_access' => RoleLevel::Supervisor],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('core.reports'), 'min_access' => RoleLevel::Supervisor],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'core']), 'min_access' => RoleLevel::Manager],
    ],
    "وبلاگ" => [
        ["module" => 'cms'],

        ["icon" => "si-chart-bar-r", "title" => "مقالات", "url" => route('cms.post.list')],
        ["icon" => " si-note-text-r", "title" => "برگه ها", "url" => route('cms.post.list', ['type' => 'page'])],
        ["icon" => "si-calendar-note-r", "title" => "تقویم محتوا", "url" => route('cms.content.calendar.list')],
        ["icon" => "si-share-r", "title" => "دسته بندی ها", "url" => route('core.term.list', ['type' => 'category', 'module' => 'cms'])],
        ["icon" => "si-comment-text-r", "title" => "نظرات", "url" => route('core.comment.list', ['et' => 'post'])],
        ["icon" => "", "title" => "قلاب ها", "url" => route('cms.post.list')],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('cms.reports'), 'min_access' => RoleLevel::Manager],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'cms']), 'min_access' => RoleLevel::Manager],
    ],
    "آموزش" => [
        ['module' => 'lms'],

        ["icon" => "si-video-queue-r", "title" => "محصولات", "url" => route('lms.product.list'), 'sub_module' => 'product', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-share-r", "title" => "دسته بندی ها", "url" => route('core.term.list', ['type' => 'category', 'module' => 'lms'])],
        ["icon" => "si-layers-r", "title" => "سوپر تایپ ها", "url" => route('core.superTypes.list', ['et' => 'lms'])],
        ["icon" => "si-layers-r", "title" => "مسیر شغلی", "url" => route('lms.career-path.list'), 'sub_module' => 'product', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-users-r", "title" => "دانشجویان", "url" => route('lms.enrollment.list'), 'sub_module' => 'assessment'],
        ["icon" => "", "title" => "تمرینات", "url" => route('lms.kata.list'), 'sub_module' => 'assessment'],
        ["icon" => "", "title" => "آزمون ها", "url" => route('lms.quiz.list'), 'sub_module' => 'assessment'],
        ["icon" => "si-users-r", "title" => "مدرسین", "url" => route('lms.teacher.list'), 'sub_module' => 'faculty'],
        ["icon" => "", "title" => "منتورها", "url" => route('lms.mentor.list'), 'sub_module' => 'faculty'],
        ["icon" => "", "title" => "کنترل کیفیت", "url" => route('lms-qc-list'), 'sub_module' => 'qc'],
        ["icon" => "", "title" => "ریویوها", "url" => route('lms.review.list'), 'sub_module' => 'qc'],
        ["icon" => "", "title" => "مدارک", "url" => route('lms-document-list'), 'sub_module' => 'assessment'],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('lms-reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'LMS'])],
    ],
    "سیستم آموزشی دوم" => [
        ['module' => 'hlms'],

        ["icon" => "si-book-open-r", "title" => "دوره ها", "url" => route('hlms.course.list')],
        ["icon" => "si-book-open-r", "title" => "دانش پذیران", "url" => route('hlms.subscription.list')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'hlms'])],
    ],
    "پشتیبانی" => [
        ['module' => 'support'],

        ["icon" => "si-book-open-r", "title" => "تاپیک ها", "url" => route('support.topic.list')],
        ["icon" => "si-book-open-r", "title" => "جامعه ها", "url" => route('support.community.list')],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('support.reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'Support'])],
    ],
    "مارکتینگ" => [
        ['module' => 'marketing'],

        ["icon" => "", "title" => "کد تخفیف", "url" => route('marketing-coupon-list')],
        ["icon" => "", "title" => "کمپین ها", "url" => route('marketing-campaign-list')],
        ["icon" => "", "title" => "پیج بیلدر", "url" => route('marketing-page-builder-list')],
        ["icon" => "", "title" => "مدیریت بنرها", "url" => route('marketing-banner-list')],
        ["icon" => "", "title" => "باشگاه مشتریان", "url" => route('marketing-customer-club-list')],
        ["icon" => "", "title" => "اتومیشن", "url" => route('marketing-automation-list')],
        ["icon" => "", "title" => "لینک پرداخت مستقیم", "url" => ''],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('marketing-reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'CMS'])],
    ],
    "سفارش‌ها" => [
        ['module' => 'salesflow'],

        ["icon" => "si-shopping-cart-r", "title" => "سفارشات", "url" => route('salesflow.cart.list'), 'sub_module' => 'cart'],
        ["icon" => "si-procent-circle-r", "title" => "کدهای تخفیف", "url" => route('salesflow.coupon.list'), 'sub_module' => 'cart'],
        ["icon" => "si-dollar-circle-r", "title" => "پراداخت ها", "url" => route('salesflow.payment.list'), 'sub_module' => 'payment'],
        ["icon" => "si-ticket-r", "title" => "درگاه ها", "url" => route('salesflow.gateway.list'), 'sub_module' => 'payment'],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => '#'],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'SalesFlow'])],
    ],
    "مالی و حسابداری" => [
        ['module' => 'accounting'],
        ["icon" => "", "title" => "اسناد حسابداری", "url" => route('accounting.document.list')],
        ["icon" => "", "title" => "درختواره حساب‌ها", "url" => route('accounting.account.list')],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => '#'],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'Accounting'])],
    ],
    "پایگاه دانش سازمان" => [
        ['module' => 'okb'],

        ["icon" => "si-book-open-r", "title" => "پایگاه دانش", "url" => route('okb.topic.list')],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('okb.reports')],
        ["icon" => "si-layers-r", "title" => "سوپر تایپ ها", "url" => route('core.superTypes.list', ['et' => 'OKBTopic'])],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'OKB'])],
    ],
    "آموزش سازمانی" => [
        ['module' => 'organization'],

        ["icon" => "si-home-r", "title" => "مدیریت سازمان‌ها", "url" => route('app.organization.list')],
        ["icon" => "si-users-r", "title" => "ثبت نامی‌ها", "url" => '#'],
        ["icon" => "si-shopping-cart-2-r", "title" => "خرید جدید", "url" => '#'],
        ["icon" => "si-newspaper-r", "title" => "گزارشات", "url" => '#'],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'Organization'])],
    ],
    "منابع انسانی" => [
        ['module' => 'hr'],

        ["icon" => "si-user-r", "title" => "کارکنان", "url" => route('hr.employees.list')],
        ["icon" => "si-briefcase-r", "title" => "عناوین شغلی", "url" => route('hr.position.list')],
        ["icon" => "si-share-r", "title" => "چارت سازمانی", "url" => route('hr.organizational.chart.list')],
        ["icon" => "si-box-r", "title" => "تیم‌ها", "url" => route('hr.team.list')],
        ["icon" => "si-award-r", "title" => "شایستگی‌ها", "url" => route('hr.competency.list')],
        ["icon" => "", "title" => "پایگاه جذب", "url" => route('hr-recruitment-list')],
        ["icon" => "", "title" => "سیبا", "url" => route('hr-siba-list')],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('hr-reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'HR'])],
    ],
    "فرایندها" => [
        ['module' => 'bpm'],

        ["icon" => "si-clipboard-text-r", "title" => "کارهای من", "url" => route('bpm.task.list')],
        ["icon" => "si-activity-r", "title" => "فرایندها", "url" => route('bpm.workflow.list')],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('bpm.reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'BPM'])],
    ],
    "گیمیفیکیشن" => [
        ['module' => 'gamification'],

        ["icon" => "si-dollar-r", "title" => "واحد‌های امتیازی", "url" => route('gamification.unit.list'), 'sub_module' => 'unit'],
        ["icon" => "si-award-r", "title" => "نشان‌ها", "url" => route('gamification.badge.list'), 'sub_module' => 'badge'],
        ["icon" => "si-gift-r", "title" => "هدایا", "url" => route('gamification.gift.list'), 'sub_module' => 'gift'],
        ["icon" => "si-file-agreement-r", "title" => "گزارشات", "url" => route('gamification-reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'Gamification'])],
    ],
    "پرسشنامه" => [
        ['module' => 'survey'],
        ["icon" => "si-comment-text-r", "title" => "پرسشنامه‌ها", "url" => route('survey.list')],
        ["icon" => "si-comment-2-text-r", "title" => "پاسخنامه‌ها", "url" => route('survey.answer.list')],
        ["icon" => "si-box-r", "title" => "کاندیدا‌ها", "url" => route('survey.candidate.list')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'Survey'])],
    ],
    "پلتفرم" => [
        ['module' => 'platform'],
        ["icon" => "si-file-agreement-r", "title" => "تنظیمات پروژه", "url" => route('core.setting', ['module' => 'Platform'])],
        ["icon" => "si-brush-r", "title" => "تنظیمات ظاهری", "url" => route('platform.theme.list')],
        ["icon" => "si-chart-column-r", "title" => "مانیتورینگ", "url" => route('platform.monitoring.management')],
        ["icon" => "si-fire-r", "title" => "رویدادها", "url" => route('platform.event.list')],
        ["icon" => "si-box-r", "title" => "مدیریت ماژول‌ها", "url" => route('platform.module.management')],
        ["icon" => "si-wrench-r", "title" => "مدیریت تنظیمات", "url" => route('platform.setting.management')],
    ],
];
