<?php

use App\Core\Access\Enums\RoleLevel;

return [
    "core" => [

        ["icon" => "si-user-r", "title" => "کاربران", "url" => route('core.user.list'), 'sub_module' => 'user', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-folder-open-r", "title" => "فایل منیجر", "url" => route('core.file.manager.list'), 'min_access' => RoleLevel::Reader],
        ["icon" => "si-user-square-r", "title" => "پرسونا", "url" => route('core.persona.list'), 'sub_module' => 'persona', 'min_access' => RoleLevel::Supervisor],
        ["icon" => "si-link-2-r", "title" => "لینک شورتنر", "url" => route('core.shortlinks.list'), 'sub_module' => 'shortlink', 'min_access' => RoleLevel::Reader],
        ["icon" => "si-calendar-note-r", "title" => "تقویم کاری", "url" => route('core.work.calendar'), 'sub_module' => 'calendar', 'min_access' => RoleLevel::Editor],
        ["icon" => "si-map-view-r", "title" => "آدرس ها", "url" => route('core.location.address.list'), 'sub_module' => 'location', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-credit-card-r", "title" => "حساب های بانکی", "url" => route('core.bank.account.list'), 'sub_module' => 'bank', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-megaphone-r", "title" => "اطلاع رسانی", "url" => route('core.notificationMessage.list'), 'sub_module' => 'notification', 'min_access' => RoleLevel::Supervisor],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => route('core.reports'), 'min_access' => RoleLevel::Supervisor],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'core', 'menu' => 'core']), 'min_access' => RoleLevel::Manager],
    ],
    "cms" => [

        ["icon" => "si-chart-bar-r", "title" => "مقالات", "url" => route('cms.post.list')],
        ["icon" => "si-calendar-r", "title" => "تقویم محتوا", "url" => route('cms.content.calendar.list')],
        ["icon" => "si-comment-2-dots-r", "title" => "نظرات", "url" => route('core.comment.list', ['et' => 'post', 'menu' => 'cms'])],
        ["icon" => "si-anchor-r", "title" => "قلاب ها", "url" => route('cms.hook.list')],
        ["icon" => "si-elements-2-r", "title" => "دسته بندی ها", "url" => route('core.term.list', ['type' => 'category', 'module' => 'cms'])],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => route('cms.reports'), 'min_access' => RoleLevel::Manager],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'cms', 'menu' => 'cms']), 'min_access' => RoleLevel::Manager],
    ],
    "shop" => [
        ["icon" => "si-shopping-cart-2-r", "title" => "محصولات", "url" => route('shop.product.list')],
        ["icon" => "si-filter-2-r", "title" => "ویژگی های محصول", "url" => route('core.attribute.list', ['entity' => 'shop_product'])],
        ["icon" => "si-elements-2-r", "title" => "دسته بندی ها", "url" => route('core.term.list', ['module' => 'shop', 'type' => 'category', 'menu' => 'shop'])],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'survey', 'menu' => 'survey'])],
    ],
    "lms" => [

        ["icon" => "si-video-queue-r", "title" => "محصولات", "url" => route('lms.product.list'), 'sub_module' => 'product', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-route-r", "title" => "مسیر شغلی", "url" => route('lms.career-path.list'), 'sub_module' => 'product', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-user-square-r", "title" => "دانشجویان", "url" => route('lms.enrollment.list'), 'sub_module' => 'assessment'],
        ["icon" => "si-comments-2-r", "title" => "پاسخ نامه‌ها", "url" => route('lms.kata.list'), 'sub_module' => 'assessment'],
        ["icon" => "si-globe-r", "title" => "هیئت علمی", "url" => route('lms.teacher.list'), 'sub_module' => 'faculty'],
        ["icon" => "si-activity-r", "title" => "کنترل کیفیت", "url" => route('lms-qc-list'), 'sub_module' => 'qc'],
        ["icon" => "si-comment-dots-r", "title" => "ریویوها", "url" => route('lms.review.list'), 'sub_module' => 'qc'],
        ["icon" => "si-shield-check-r", "title" => "مدارک", "url" => route('lms-document-list'), 'sub_module' => 'assessment'],
        ["icon" => "si-elements-2-r", "title" => "دسته بندی ها", "url" => route('core.term.list', ['type' => 'category', 'module' => 'lms'])],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => route('lms-reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'lms', 'menu' => 'lms'])],
    ],
    "hlms" => [

        ["icon" => "si-video-queue-r", "title" => "دوره ها", "url" => route('hlms.course.list')],
        ["icon" => "si-user-square-r", "title" => "دانش پذیران", "url" => route('hlms.subscription.list')],
        ["icon" => "si-comments-2-r", "title" => "پاسخنامه ها", "url" => '#'],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'hlms'])],
        ["icon" => "si-play-circle-r", "title" => "مشاهده دوره", "url" => route('hlms.course.screenb')],
    ],
    "support" => [

        ["icon" => "si-comments-r", "title" => "تاپیک ها", "url" => route('support.topic.list')],
        ["icon" => "si-modules-r", "title" => "جامعه ها", "url" => route('support.community.list')],
        ["icon" => "si-elements-2-r", "title" => "دسته بندی ها", "url" => route('core.term.list', ['type' => 'category', 'module' => 'support'])],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => route('support.reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'support', 'menu' => 'support'])],
    ],
    "marketing" => [

        ["icon" => "si-crosshair-r", "title" => "کمپین ها", "url" => route('marketing-campaign-list')],
        ["icon" => "si-image-3-r", "title" => "مدیریت بنرها", "url" => route('marketing-banner-list')],
        ["icon" => "si-user-circle-r", "title" => "باشگاه مشتریان", "url" => route('marketing-customer-club-list')],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => route('marketing-reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'cms', 'menu' => 'marketing'])],
    ],
    "salesflow" => [

        ["icon" => "si-shopping-cart-r", "title" => "سفارشات", "url" => route('salesflow.cart.list'), 'sub_module' => 'cart'],
        ["icon" => "si-procent-circle-r", "title" => "کدهای تخفیف", "url" => route('salesflow.coupon.list'), 'sub_module' => 'cart'],
        ["icon" => "si-cash-r", "title" => "پرداخت ها", "url" => route('salesflow.payment.list'), 'sub_module' => 'payment'],
        ["icon" => "si-credit-card-outcome-r", "title" => "لینک پرداخت مستقیم", "url" => ''],
        ["icon" => "si-arrow-swap-r", "title" => "درگاه ها", "url" => route('salesflow.gateway.list'), 'sub_module' => 'payment'],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => '#'],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'salesflow', 'menu' => 'salesflow'])],
    ],
    "accounting" => [

        ["icon" => "si-file-plus-r", "title" => "اسناد حسابداری", "url" => route('accounting.document.list')],
        ["icon" => "si-share-r", "title" => "درختواره حساب‌ها", "url" => route('accounting.account.list')],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => '#'],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'accounting', 'menu' => 'accounting'])],
    ],
    "okb" => [

        ["icon" => "si-book-open-r", "title" => "پایگاه دانش", "url" => route('okb.topic.list')],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => route('okb.reports')],
        ["icon" => "si-elements-2-r", "title" => "دسته بندی ها", "url" => route('core.term.list', ['module' => 'OKBTopic', 'type' => 'category', 'menu' => 'okb'])],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'okb', 'menu' => 'okb'])],
    ],
    "organization" => [

        ["icon" => "si-home-r", "title" => "مدیریت سازمان‌ها", "url" => route('app.organization.list')],
        ["icon" => "si-users-r", "title" => "ثبت نامی‌ها", "url" => '#'],
        ["icon" => "si-shopping-cart-2-r", "title" => "خرید جدید", "url" => '#'],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => '#'],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'organization', 'menu' => 'organization'])],
    ],
    "hr" => [

        ["icon" => "si-users-r", "title" => "کارکنان", "url" => route('hr.employees.list')],
        ["icon" => "si-briefcase-r", "title" => "عناوین شغلی", "url" => route('hr.position.list')],
        ["icon" => "si-share-r", "title" => "چارت سازمانی", "url" => route('hr.organizational.chart.list')],
        ["icon" => "si-box-r", "title" => "تیم‌ها", "url" => route('hr.team.list')],
        ["icon" => "si-award-r", "title" => "شایستگی‌ها", "url" => route('hr.competency.list')],
        ["icon" => "si-user-arrow-bottom-r", "title" => "پایگاه جذب", "url" => route('hr-recruitment-list')],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => route('hr-reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'hr', 'menu' => 'hr'])],
    ],
    "bpm" => [

        ["icon" => "si-stack-r", "title" => "کارهای من", "url" => route('bpm.task.list')],
        ["icon" => "si-route-r", "title" => "فرایندها", "url" => route('bpm.workflow.list')],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => route('bpm.reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'bpm', 'menu' => 'bpm'])],
    ],
    "gamification" => [

        ["icon" => "si-star-r", "title" => "واحد‌های امتیازی", "url" => route('gamification.unit.list'), 'sub_module' => 'unit'],
        ["icon" => "si-award-r", "title" => "نشان‌ها", "url" => route('gamification.badge.list'), 'sub_module' => 'badge'],
        ["icon" => "si-gift-r", "title" => "هدایا", "url" => route('gamification.gift.list'), 'sub_module' => 'gift'],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => route('gamification-reports')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'gamification', 'menu' => 'gamification'])],
    ],
    "survey" => [

        ["icon" => "si-comment-2-question-r", "title" => "پرسشنامه‌ها", "url" => route('survey.list')],
        ["icon" => "si-comments-2-r", "title" => "پاسخنامه‌ها", "url" => route('survey.answer.list')],
        ["icon" => "si-box-r", "title" => "کاندیدا‌ها", "url" => route('survey.candidate.list')],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'survey', 'menu' => 'survey'])],
    ],
    "messenger" => [
        ["icon" => "si-comment-dots-r", "title" => "گفتگوهای من", "url" => ''],
        ["icon" => "si-comments-r", "title" => "مدیریت گفتگوها", "url" => ''],
        ["icon" => "si-alert-octagon-r", "title" => "ریپورت‌های کاربران", "url" => ''],
        ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => ''],
        ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => route('core.setting', ['module' => 'messenger', 'menu' => 'messenger'])],
    ],
    "platform" => [

        ["icon" => "si-chart-line-r", "title" => "تنظیمات پروژه", "url" => route('core.setting', ['module' => 'platform', 'menu' => 'platform'])],
        ["icon" => "si-brush-r", "title" => "تنظیمات ظاهری", "url" => route('platform.theme.list')],
        ["icon" => "si-sticker-r", "title" => "آیکن‌ها", "url" => route('platform.icon.list')],
        ["icon" => "si-activity-r", "title" => "مانیتورینگ", "url" => route('platform.monitoring.management')],
        ["icon" => "si-fire-r", "title" => "رویدادها", "url" => route('platform.event.list')],
        ["icon" => "si-soundwave-r", "title" => "مدیریت لاگ‌ها", "url" => route('core.action.log.list', ['menu' => 'platform']), 'sub_module' => 'actionlog', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-import-3-r", "title" => "درون‌ریز وردپرس", "url" => route('core.wp.importer', ['menu' => 'platform']), 'sub_module' => 'wpimporter', 'min_access' => RoleLevel::Manager],
        ["icon" => "si-modules-r", "title" => "مدیریت ماژول‌ها", "url" => route('platform.module.list')],
        ["icon" => "si-gear-2-r", "title" => "مدیریت تنظیمات", "url" => route('platform.setting.management')],
    ],
];
