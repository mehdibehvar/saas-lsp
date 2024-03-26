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

use App\Core\Access\Enums\RoleLevel;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\SuperType\Entities\SuperType;
use App\Modules\LMS\Faculty\Enums\FacultyType;

$lmsSuperType = SuperType::query()->where('entity_type', '=', 'lms_products')->count();

return [
    'core' => [
        [
            'icon'       => 'si-chart-column-r',
            'title'      => 'داشبوردها',
            'url'        => route('dashboard.manager.list'),
            'sub_module' => 'bi',
            'min_access' => RoleLevel::Manager,
        ],
        [
            'icon'       => 'si-user-r',
            'title'      => 'کاربران',
            'url'        => route('core.user.list'),
            'sub_module' => 'user',
            'min_access' => RoleLevel::Manager,
        ],
        [
            'icon'       => 'si-folder-open-r',
            'title'      => 'فایل منیجر',
            'url'        => route('core.file.manager.list'),
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'       => 'si-user-square-r',
            'title'      => 'پرسونا',
            'url'        => route('core.persona.list'),
            'sub_module' => 'persona',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-link-2-r',
            'title'      => 'لینک شورتنر',
            'url'        => route('core.shortlink.list'),
            'sub_module' => 'shortlink',
            'min_access' => RoleLevel::Reader,
        ],
        //        ["icon" => "si-calendar-note-r", "title" => "تقویم کاری", "url" => route('core.work.calendar'), 'sub_module' => 'calendar', 'min_access' => RoleLevel::Editor],
        [
            'icon'       => 'si-map-view-r',
            'title'      => 'آدرس ها',
            'url'        => route('core.location.address.list'),
            'sub_module' => 'location',
            'min_access' => RoleLevel::Manager,
        ],
        [
            'icon'       => 'si-credit-card-r',
            'title'      => 'حساب های بانکی',
            'url'        => route('core.bank.account.list'),
            'sub_module' => 'bank',
            'min_access' => RoleLevel::Manager,
        ],
        [
            'icon'       => 'si-layers-r',
            'title'      => 'برند ها',
            'url'        => route('core.brand.list'),
            'min_access' => RoleLevel::Manager,
        ],
        [
            'icon'       => 'si-megaphone-r',
            'title'      => 'نوتیفیکیشن',
            'url'        => route('core.eventNotification.list'),
            'sub_module' => 'notification',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-megaphone-r',
            'title'      => 'اعلامیه‌ها',
            'url'        => route('core.announcement.list'),
            'sub_module' => 'announcement',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-shuffle-r',
            'title'      => 'مدیریت فرایند',
            'url'        => route('bpms.workflow.list'),
            'sub_module' => 'bpms',
            'min_access' => RoleLevel::Manager,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => route('core.reports'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'core',
                'menu'   => 'core',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'cms' => [
        [
            'icon'       => 'si-chart-bar-r',
            'title'      => 'مقالات',
            'url'        => route('cms.post.list'),
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'       => 'si-calendar-r',
            'title'      => 'تقویم محتوا',
            'url'        => route('cms.content.calendar.list'),
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'  => 'si-comment-2-dots-r',
            'title' => 'نظرات',
            'url'   => route('core.comment.list', [
                'et'   => 'cms_posts',
                'menu' => 'cms',
            ]),
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'       => 'si-anchor-r',
            'title'      => 'قلاب ها',
            'url'        => route('cms.hook.list'),
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'  => 'si-elements-2-r',
            'title' => 'دسته بندی ها',
            'url'   => route('core.term.list', [
                'type'   => 'category',
                'module' => 'cms',
                'et'     => 'cms_posts',
            ]),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => route('cms.reports'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'cms',
                'menu'   => 'cms',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'shop' => [
        [
            'icon'  => 'si-shopping-cart-2-r',
            'title' => 'محصولات',
            'url'   => route('shop.product.list', [
                'has_inventory' => true,
            ]),
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'  => 'si-elements-2-r',
            'title' => 'دسته بندی ها',
            'url'   => route('core.term.list', [
                'module' => 'shop',
                'type'   => 'category',
                'menu'   => 'shop',
                'et'     => 'shop_products',
            ]),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-shopping-bag-2-r',
            'title' => 'سفارشات',
            'url'   => route('shop.order.list', [
                'csi' => ['start', 'middle'],
            ]),
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'  => 'si-stack-r',
            'title' => 'وضعیت های سفارشی',
            'url'   => route('core.custom-status.list', [
                'et'   => 'shop_orders',
                'menu' => 'shop',
            ]),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'shop',
                'menu'   => 'shop',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'lms' => [
        [
            'icon'       => 'si-video-queue-r',
            'title'      => 'محصولات',
            'url'        => route('lms.product.list'),
            'sub_module' => 'product',
            'min_access' => RoleLevel::Editor,
        ],
        $lmsSuperType > 0 ? [
            'icon'       => 'si-route-r',
            'title'      => 'مسیر شغلی',
            'url'        => route('lms.career-path.list'),
            'sub_module' => 'product',
            'min_access' => RoleLevel::Supervisor,
        ] : [],
        [
            'icon'       => 'si-user-square-r',
            'title'      => 'دانشجویان',
            'url'        => route('lms.enrollment.list'),
            'sub_module' => 'enrollment',
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'  => 'si-comment-2-question-r',
            'title' => 'لیست تمرین‌ها',
            'url'   => route('core.quiz.list', [
                'entity_type' => 'lms_product_items',
                'type'        => 'descriptive',
                'menu'        => 'lms',
            ]),
            'sub_module' => 'quiz',
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'  => 'si-list-unordered-4-r',
            'title' => 'لیست آزمون‌ها',
            'url'   => route('core.quiz.list', [
                'entity_type' => 'lms_product_items',
                'type'        => 'multi_choice',
                'menu'        => 'lms',
            ]),
            'sub_module' => 'quiz',
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'  => 'si-book-queue-r',
            'title' => 'پاسخ نامه‌ها',
            'url'   => route('core.quiz.answersheet.list', [
                'menu' => 'lms',
            ]),
            'sub_module' => 'quiz',
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'  => 'si-globe-r',
            'title' => 'هیئت علمی',
            'url'   => route('lms.faculty.list', [
                'type' => strtolower(FacultyType::Teacher->name),
            ]),
            'sub_module' => 'faculty',
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-activity-r',
            'title'      => 'کنترل کیفیت',
            'url'        => route('lms-qc-list'),
            'sub_module' => 'qc',
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-comment-dots-r',
            'title'      => 'ریویوها',
            'url'        => route('lms.review.list'),
            'sub_module' => 'qc',
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-shield-check-r',
            'title'      => 'مدارک',
            'url'        => route('lms-document-list'),
            'sub_module' => 'qc',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-elements-2-r',
            'title' => 'دسته بندی ها',
            'url'   => route('core.term.list', [
                'type'   => 'category',
                'module' => 'lms',
                'et'     => 'lms_products',
            ]),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => route('lms-reports'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'lms',
                'menu'   => 'lms',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'hlms' => [
        [
            'icon'       => 'si-video-queue-r',
            'title'      => 'دوره ها',
            'url'        => route('hlms.course.list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-user-square-r',
            'title'      => 'دانش پذیران',
            'url'        => route('hlms.subscription.list'),
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'  => 'si-comments-2-r',
            'title' => 'پاسخنامه ها',
            'url'   => route('hlms.answersheet.list', [
                'type' => QuestionType::Descriptive->value,
            ]),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => '#',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'hlms',
                'menu'   => 'hlms',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'support' => [
        [
            'icon'       => 'si-comments-r',
            'title'      => 'تاپیک ها',
            'url'        => route('support.topic.list'),
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'       => 'si-modules-r',
            'title'      => 'جامعه ها',
            'url'        => route('support.community.list'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-elements-2-r',
            'title' => 'دسته بندی ها',
            'url'   => route('core.term.list', [
                'type'   => 'category',
                'module' => 'support',
                'et'     => 'support_topics',
            ]),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => route('support.reports'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-gear-2-r',
            'title'      => 'تنظیمات',
            'url'        => route('support.setting'),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'marketing' => [
        [
            'icon'       => 'si-crosshair-r',
            'title'      => 'کمپین ها',
            'url'        => route('marketing.campaign.list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-image-3-r',
            'title'      => 'جایگاه های پروموشن',
            'url'        => route('marketing.promotion-position.list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-user-circle-r',
            'title'      => 'باشگاه مشتریان',
            'url'        => '#',
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-google',
            'title'      => 'مدیریت سئو',
            'url'        => route('marketing.seo.dashboard'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => '#',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'marketing',
                'menu'   => 'marketing',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'salesflow' => [
        [
            'icon'       => 'si-shopping-cart-r',
            'title'      => 'سبد خرید',
            'url'        => route('salesflow.cart.list'),
            'sub_module' => 'cart',
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'       => 'si-procent-circle-r',
            'title'      => 'کدهای تخفیف',
            'url'        => route('salesflow.coupon.list'),
            'sub_module' => 'cart',
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'       => 'si-cash-r',
            'title'      => 'پرداخت ها',
            'url'        => route('salesflow.payment.list'),
            'sub_module' => 'payment',
            'min_access' => RoleLevel::Supervisor,
        ],
        //        ["icon" => "si-credit-card-outcome-r", "title" => "لینک پرداخت مستقیم", "url" => '', 'min_access' => RoleLevel::Author],
        [
            'icon'       => 'si-arrow-swap-r',
            'title'      => 'درگاه ها',
            'url'        => route('salesflow.gateway.list'),
            'sub_module' => 'payment',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => '#',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'salesflow',
                'menu'   => 'salesflow',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'accounting' => [
        [
            'icon'       => 'si-file-plus-r',
            'title'      => 'اسناد حسابداری',
            'url'        => route('accounting.document.list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-share-r',
            'title'      => 'درختواره حساب‌ها',
            'url'        => route('accounting.account.list'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => '#',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'accounting',
                'menu'   => 'accounting',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'okb' => [
        [
            'icon'       => 'si-book-open-r',
            'title'      => 'پایگاه دانش',
            'url'        => route('okb.topic.list'),
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'  => 'si-elements-2-r',
            'title' => 'دسته بندی ها',
            'url'   => route('core.term.list', [
                'module' => 'OKBTopic',
                'type'   => 'category',
                'menu'   => 'okb',
                'et'     => 'okb_topics',
            ]),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => route('okb.reports'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'okb',
                'menu'   => 'okb',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'organization' => [
        // TODO Need to refactor
        [
            'icon'       => 'si-home-r',
            'title'      => 'مدیریت سازمان‌ها',
            'url'        => route('app.organization.list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-users-r',
            'title'      => 'ثبت نامی‌ها',
            'url'        => '#',
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-shopping-cart-2-r',
            'title'      => 'خرید جدید',
            'url'        => '#',
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => '#',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'organization',
                'menu'   => 'organization',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'hr' => [
        [
            'icon'       => 'si-users-r',
            'title'      => 'کارکنان',
            'url'        => route('hr.employees.list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-briefcase-r',
            'title'      => 'عناوین شغلی',
            'url'        => route('hr.position.list'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-share-r',
            'title'      => 'چارت سازمانی',
            'url'        => route('hr.organizational.chart.list'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-box-r',
            'title'      => 'تیم‌ها',
            'url'        => route('hr.team.list'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-award-r',
            'title'      => 'شایستگی‌ها',
            'url'        => route('hr.competency.list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-user-arrow-bottom-r',
            'title'      => 'پایگاه جذب',
            'url'        => route('hr-recruitment-list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => route('hr-reports'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'hr',
                'menu'   => 'hr',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'crm' => [
        [
            'icon'  => 'si-phone-r',
            'title' => 'فروش',
            'url'   => route('bpms.workflow.toScreen', [
                'type' => 'sale',
            ]),
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'  => 'si-heart-r',
            'title' => 'پیگیری مشتری',
            'url'   => route('bpms.workflow.toScreen', [
                'type' => 'crm',
            ]),
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'  => 'si-receipt-r',
            'title' => 'درخواست‌ها',
            'url'   => route('bpms.workflow.toScreen', [
                'type' => 'request',
            ]),
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => route('gamification-reports'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'crm',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'gamification' => [
        [
            'icon'       => 'si-star-r',
            'title'      => 'واحد‌های امتیازی',
            'url'        => route('gamification.unit.list'),
            'sub_module' => 'unit',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-award-r',
            'title'      => 'نشان‌ها',
            'url'        => route('gamification.badge.list'),
            'sub_module' => 'badge',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-gift-r',
            'title'      => 'هدایا',
            'url'        => route('gamification.gift.list'),
            'sub_module' => 'gift',
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => route('gamification-reports'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'gamification',
                'menu'   => 'gamification',
            ]),
            'min_access' => RoleLevel::Supervisor,
        ],
    ],
    'survey' => [
        [
            'icon'       => 'si-comment-2-question-r',
            'title'      => 'پرسشنامه‌ها',
            'url'        => route('survey.list'),
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'       => 'si-comments-2-r',
            'title'      => 'پاسخنامه‌ها',
            'url'        => route('survey.answer.list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-box-r',
            'title'      => 'کاندیدا‌ها',
            'url'        => route('survey.candidate.list'),
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'survey',
                'menu'   => 'survey',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'messenger' => [
        [
            'icon'       => 'si-comment-dots-r',
            'title'      => 'گفتگوهای من',
            'url'        => '',
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'       => 'si-comments-r',
            'title'      => 'مدیریت گفتگوها',
            'url'        => '',
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-alert-octagon-r',
            'title'      => 'ریپورت‌های کاربران',
            'url'        => '',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-chart-line-r',
            'title'      => 'گزارشات',
            'url'        => '',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'  => 'si-gear-2-r',
            'title' => 'تنظیمات',
            'url'   => route('core.setting', [
                'module' => 'messenger',
                'menu'   => 'messenger',
            ]),
            'min_access' => RoleLevel::Manager,
        ],
    ],
    'portfolio' => [
        [
            'icon'       => 'si-devices-r',
            'title'      => 'نمونه کارها',
            'url'        => route('portfolio.list'),
            'min_access' => RoleLevel::Reader,
        ],
    ],
    'platform' => [
        [
            'icon'  => 'si-chart-line-r',
            'title' => 'تنظیمات پروژه',
            'url'   => route('core.setting', [
                'module' => 'platform',
                'menu'   => 'platform',
            ]),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-gear-2-r',
            'title'      => 'تنظیمات سرویس‌ها',
            'url'        => route('platform.services.setting'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-brush-r',
            'title'      => 'تنظیمات ظاهری',
            'url'        => route('platform.theme.list'),
            'min_access' => RoleLevel::Editor,
        ],
        [
            'icon'       => 'si-sticker-r',
            'title'      => 'آیکون‌ها',
            'url'        => route('platform.icon.list'),
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'       => 'si-fire-r',
            'title'      => 'ایونت‌ها',
            'url'        => route('platform.event.list'),
            'min_access' => RoleLevel::Author,
        ],
        [
            'icon'  => 'si-import-3-r',
            'title' => 'درون‌ریز وردپرس',
            'url'   => route('core.wp.importer', [
                'menu' => 'platform',
            ]),
            'sub_module' => 'wpimporter',
            'min_access' => RoleLevel::Supervisor,
        ],
        [
            'icon'       => 'si-modules-r',
            'title'      => 'مدیریت ماژول‌ها',
            'url'        => route('platform.module.list'),
            'min_access' => RoleLevel::Manager,
        ],
        [
            'icon'       => 'si-activity-r',
            'title'      => 'مانیتورینگ',
            'url'        => route('platform.monitoring.management'),
            'min_access' => RoleLevel::Reader,
        ],
        [
            'icon'       => 'si-server-r',
            'title'      => 'سوییچر',
            'url'        => route('core.switcher.index'),
            'min_access' => RoleLevel::Supervisor,
        ],
    ],
];
