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

namespace App;

use App\Core\Access\Enums\RoleLevel;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\SuperType\Repositories\SuperTypeRepository;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use Illuminate\Support\Arr;

class MenuService
{
    private int $lmsSuperType;

    public function __construct()
    {
        $this->lmsSuperType = resolve(SuperTypeRepository::class)->where('entity_type', '=', 'lms_products')->count();
    }

    public function getMenus(): array
    {
        $menus = [
            [
                'title'                 => 'مدیریت',
                'module'                => 'core',
                'default_menu_expanded' => true,
                'sub_menus'             => [
                    [
                        'title'      => 'داشبوردها',
                        'icon'       => 'si-chart-column-r',
                        'url'        => safe_route('dashboard.manager.list'),
                        'module'     => 'bi',
                        'min_access' => RoleLevel::Manager,
                    ],
                    [
                        'title'      => 'کاربران',
                        'icon'       => 'si-user-r',
                        'url'        => safe_route('core.user.list'),
                        'module'     => 'user',
                        'min_access' => RoleLevel::Manager,
                    ],
                    [
                        'title'      => 'فایل منیجر',
                        'icon'       => 'si-folder-open-r',
                        'url'        => safe_route('core.file.manager.list'),
                        'module'     => 'attachment',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title'      => 'پرسونا',
                        'icon'       => 'si-user-square-r',
                        'url'        => safe_route('core.persona.list'),
                        'module'     => 'persona',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'لینک شورتنر',
                        'icon'  => 'si-link-2-r',
                        'url'   => safe_route('core.shortlink.list', [
                            'tab' => 'manually',
                        ]),
                        'module'     => 'shortlink',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title'      => 'آدرس‌ها',
                        'icon'       => 'si-map-view-r',
                        'url'        => safe_route('core.location.address.list'),
                        'module'     => 'location',
                        'min_access' => RoleLevel::Manager,
                    ],
                    [
                        'title'      => 'حساب‌های بانکی',
                        'icon'       => 'si-credit-card-r',
                        'url'        => safe_route('core.bank.account.list'),
                        'module'     => 'bank',
                        'min_access' => RoleLevel::Manager,
                    ],
                    [
                        'title'      => 'برندها',
                        'icon'       => 'si-layers-r',
                        'url'        => safe_route('core.brand.list'),
                        'module'     => 'brand',
                        'min_access' => RoleLevel::Manager,
                    ],
                    [
                        'title'      => 'نوتیفیکیشن',
                        'icon'       => 'si-megaphone-r',
                        'url'        => safe_route('core.eventNotification.list'),
                        'module'     => 'notification',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'اعلامیه‌ها',
                        'icon'       => 'si-megaphone-r',
                        'url'        => safe_route('core.announcement.list'),
                        'module'     => 'announcement',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'مدیریت فرایند',
                        'icon'       => 'si-shuffle-r',
                        'url'        => safe_route('bpms.workflow.list'),
                        'module'     => 'bpms',
                        'min_access' => RoleLevel::Manager,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => safe_route('core.reports'),
                        'module'     => 'core', // TODO
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'core',
                            'menu'   => 'core',
                        ]),
                        'module'     => 'platform',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'مدیریت محتوا',
                'module'    => 'cms',
                'sub_menus' => [
                    [
                        'title'      => 'مقالات',
                        'icon'       => 'si-chart-bar-r',
                        'url'        => safe_route('cms.post.list'),
                        'module'     => 'cms',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title'      => 'تقویم محتوا',
                        'icon'       => 'si-calendar-r',
                        'url'        => safe_route('cms.content.calendar.list'),
                        'module'     => 'cms',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title' => 'نظرات',
                        'icon'  => 'si-comment-2-dots-r',
                        'url'   => safe_route('core.comment.list', [
                            'et'   => 'cms_posts',
                            'menu' => 'cms',
                        ]),
                        'module'     => 'comment',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title'      => 'قلاب‌ها',
                        'icon'       => 'si-anchor-r',
                        'url'        => safe_route('cms.hook.list'),
                        'module'     => 'cms',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title' => 'دسته‌بندی‌ها',
                        'icon'  => 'si-elements-2-r',
                        'url'   => safe_route('core.term.list', [
                            'type'   => 'category',
                            'module' => 'cms',
                            'et'     => 'cms_posts',
                        ]),
                        'module'     => 'term',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => safe_route('cms.reports'),
                        'module'     => 'cms',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'cms',
                            'menu'   => 'cms',
                        ]),
                        'module'     => 'core', // TODO
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'فروشگاه اینترنتی',
                'module'    => 'shop',
                'sub_menus' => [
                    [
                        'title' => 'محصولات',
                        'icon'  => 'si-shopping-cart-2-r',
                        'url'   => safe_route('shop.product.list', [
                            'has_inventory' => true,
                        ]),
                        'module'     => 'shop',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title' => 'دسته‌بندی‌ها',
                        'icon'  => 'si-elements-2-r',
                        'url'   => safe_route('core.term.list', [
                            'module' => 'shop',
                            'type'   => 'category',
                            'menu'   => 'shop',
                            'et'     => 'shop_products',
                        ]),
                        'module'     => 'term',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'سفارشات',
                        'icon'  => 'si-shopping-bag-2-r',
                        'url'   => safe_route('shop.order.list', [
                            'csi' => ['start', 'middle'],
                        ]),
                        'module'     => 'shop',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title' => 'وضعیت‌های سفارشی',
                        'icon'  => 'si-stack-r',
                        'url'   => safe_route('core.custom-status.list', [
                            'et'   => 'shop_orders',
                            'menu' => 'shop',
                        ]),
                        'module'     => 'customstatus',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'shop',
                            'menu'   => 'shop',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'سیستم آموزشی',
                'module'    => 'lms',
                'sub_menus' => [
                    [
                        'icon'       => 'si-video-queue-r',
                        'title'      => 'محصولات',
                        'url'        => safe_route('lms.product.list'),
                        'module'     => 'product',
                        'min_access' => RoleLevel::Editor,
                    ],
                    $this->lmsSuperType > 0 ? [
                        'title'      => 'مسیر شغلی',
                        'icon'       => 'si-route-r',
                        'url'        => safe_route('lms.career-path.list'),
                        'module'     => 'product',
                        'min_access' => RoleLevel::Supervisor,
                    ] : [],
                    [
                        'title'      => 'دانشجویان',
                        'icon'       => 'si-user-square-r',
                        'url'        => safe_route('lms.enrollment.list'),
                        'module'     => 'enrollment',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title' => 'تمرین‌ها',
                        'icon'  => 'si-comment-2-question-r',
                        'url'   => safe_route('core.quiz.list', [
                            'entity_type' => 'lms_product_items',
                            'type'        => 'descriptive',
                            'menu'        => 'lms',
                        ]),
                        'module'     => 'quiz',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title' => 'آزمون‌ها',
                        'icon'  => 'si-list-unordered-4-r',
                        'url'   => safe_route('core.quiz.list', [
                            'entity_type' => 'lms_product_items',
                            'type'        => 'multi_choice',
                            'menu'        => 'lms',
                        ]),
                        'module'     => 'quiz',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title' => 'پاسخ‌نامه‌ها',
                        'icon'  => 'si-book-queue-r',
                        'url'   => safe_route('core.quiz.answersheet.list', [
                            'menu' => 'lms',
                        ]),
                        'module'     => 'quiz',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title' => 'لیست آثار',
                        'icon'  => 'si-layers-r',
                        'url'   => safe_route('lms.opus.list', [
                            'entity_type' => 'lms_product_opus',
                            'type'        => 'descriptive',
                            'menu'        => 'lms',
                        ]),
                        'module'     => 'product',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title' => 'هیئت علمی',
                        'icon'  => 'si-globe-r',
                        'url'   => safe_route('lms.faculty.list', [
                            'type' => strtolower(FacultyType::Teacher->name),
                        ]),
                        'module'     => 'faculty',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'کنترل کیفیت',
                        'icon'       => 'si-activity-r',
                        'url'        => safe_route('lms-qc-list'),
                        'module'     => 'qc',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'ریویوها',
                        'icon'       => 'si-comment-dots-r',
                        'url'        => safe_route('lms.review.list'),
                        'module'     => 'qc',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'مدارک',
                        'icon'       => 'si-shield-check-r',
                        'url'        => safe_route('lms-document-list'),
                        'module'     => 'qc', // TODO
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'دسته‌بندی‌ها',
                        'icon'  => 'si-elements-2-r',
                        'url'   => safe_route('core.term.list', [
                            'type'   => 'category',
                            'module' => 'lms',
                            'et'     => 'lms_products',
                        ]),
                        'module'     => 'term',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => safe_route('lms-reports'),
                        'module'     => 'lms',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'lms',
                            'menu'   => 'lms',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'سیستم آموزشی هاروارد',
                'module'    => 'hlms',
                'sub_menus' => [
                    [
                        'title'      => 'دوره‌ها',
                        'icon'       => 'si-video-queue-r',
                        'url'        => safe_route('hlms.course.list'),
                        'module'     => 'hlms',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'دانش پذیران',
                        'icon'       => 'si-user-square-r',
                        'url'        => safe_route('hlms.subscription.list'),
                        'module'     => 'hlms',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title' => 'پاسخنامه‌ها',
                        'icon'  => 'si-comments-2-r',
                        'url'   => safe_route('hlms.answersheet.list', [
                            'type' => QuestionType::Descriptive->value,
                        ]),
                        'module'     => 'hlms',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => '#',
                        'module'     => 'hlms',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'hlms',
                            'menu'   => 'hlms',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'پشتیبانی',
                'module'    => 'support',
                'sub_menus' => [
                    [
                        'title'      => 'تاپیک‌ها',
                        'icon'       => 'si-comments-r',
                        'url'        => safe_route('support.topic.list'),
                        'module'     => 'support',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title'      => 'جامعه‌ها',
                        'icon'       => 'si-modules-r',
                        'url'        => safe_route('support.community.list'),
                        'module'     => 'support',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'دسته‌بندی‌ها',
                        'icon'  => 'si-elements-2-r',
                        'url'   => safe_route('core.term.list', [
                            'type'   => 'category',
                            'module' => 'support',
                            'et'     => 'support_topics',
                        ]),
                        'module'     => 'term',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => safe_route('support.reports'),
                        'module'     => 'support',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'support',
                            'menu'   => 'support',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'مارکتینگ',
                'module'    => 'marketing',
                'sub_menus' => [
                    [
                        'title'      => 'کمپین‌ها',
                        'icon'       => 'si-crosshair-r',
                        'url'        => safe_route('marketing.campaign.list'),
                        'module'     => 'campaign',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'جایگاه‌های پروموشن',
                        'icon'       => 'si-image-3-r',
                        'url'        => safe_route('marketing.promotion-position.list'),
                        'module'     => 'promotionposition',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'باشگاه مشتریان',
                        'icon'       => 'si-user-circle-r',
                        'url'        => '#',
                        'module'     => 'marketing',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'مدیریت سئو',
                        'icon'       => 'si-google',
                        'url'        => safe_route('marketing.seo.dashboard'),
                        'module'     => 'seo',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => '#',
                        'module'     => 'marketing',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'marketing',
                            'menu'   => 'marketing',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'جریان فروش',
                'module'    => 'salesflow',
                'sub_menus' => [
                    [
                        'title'      => 'سبد خرید',
                        'icon'       => 'si-shopping-cart-r',
                        'url'        => safe_route('salesflow.cart.list'),
                        'module'     => 'cart',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title'      => 'کدهای تخفیف',
                        'icon'       => 'si-procent-circle-r',
                        'url'        => safe_route('salesflow.coupon.list'),
                        'module'     => 'cart',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title'      => 'پرداخت‌ها',
                        'icon'       => 'si-cash-r',
                        'url'        => safe_route('salesflow.payment.list'),
                        'module'     => 'payment',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'درگاه‌ها',
                        'icon'       => 'si-arrow-swap-r',
                        'url'        => safe_route('salesflow.gateway.list'),
                        'module'     => 'payment',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => '#',
                        'module'     => 'salesflow',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'salesflow',
                            'menu'   => 'salesflow',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'مالی و حسابداری',
                'module'    => 'accounting',
                'sub_menus' => [
                    [
                        'title'      => 'اسناد حسابداری',
                        'icon'       => 'si-file-plus-r',
                        'url'        => safe_route('accounting.document.list'),
                        'module'     => 'accounting',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'درختواره حساب‌ها',
                        'icon'       => 'si-share-r',
                        'url'        => safe_route('accounting.account.list'),
                        'module'     => 'accounting',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => '#',
                        'module'     => 'accounting',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'accounting',
                            'menu'   => 'accounting',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'پایگاه دانش سازمان',
                'module'    => 'okb',
                'sub_menus' => [
                    [
                        'title'      => 'پایگاه دانش',
                        'icon'       => 'si-book-open-r',
                        'url'        => safe_route('okb.topic.list'),
                        'module'     => 'okb',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title' => 'دسته‌بندی‌ها',
                        'icon'  => 'si-elements-2-r',
                        'url'   => safe_route('core.term.list', [
                            'module' => 'OKBTopic',
                            'type'   => 'category',
                            'menu'   => 'okb',
                            'et'     => 'okb_topics',
                        ]),
                        'module'     => 'term',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => safe_route('okb.reports'),
                        'module'     => 'okb',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'okb',
                            'menu'   => 'okb',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'ساختار سازمانی',
                'module'    => 'organization',
                'sub_menus' => [
                    [
                        'title'      => 'مدیریت سازمان‌ها',
                        'icon'       => 'si-home-r',
                        'url'        => safe_route('app.organization.list'),
                        'module'     => 'organization',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'ثبت نامی‌ها',
                        'icon'       => 'si-users-r',
                        'url'        => '#',
                        'module'     => 'organization',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'خرید جدید',
                        'icon'       => 'si-shopping-cart-2-r',
                        'url'        => '#',
                        'module'     => 'organization',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => '#',
                        'module'     => 'organization',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'organization',
                            'menu'   => 'organization',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'منابع سازمانی',
                'module'    => 'hr',
                'sub_menus' => [
                    [
                        'title'      => 'کارکنان',
                        'icon'       => 'si-users-r',
                        'url'        => safe_route('hr.employees.list'),
                        'module'     => 'hr',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'عناوین شغلی',
                        'icon'       => 'si-briefcase-r',
                        'url'        => safe_route('hr.position.list'),
                        'module'     => 'hr',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'چارت سازمانی',
                        'icon'       => 'si-share-r',
                        'url'        => safe_route('hr.organizational.chart.list'),
                        'module'     => 'hr',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'تیم‌ها',
                        'icon'       => 'si-box-r',
                        'url'        => safe_route('hr.team.list'),
                        'module'     => 'hr',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'شایستگی‌ها',
                        'icon'       => 'si-award-r',
                        'url'        => safe_route('hr.competency.list'),
                        'module'     => 'hr',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'پایگاه جذب',
                        'icon'       => 'si-user-arrow-bottom-r',
                        'url'        => safe_route('hr-recruitment-list'),
                        'module'     => 'hr',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => safe_route('hr-reports'),
                        'module'     => 'hr',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'hr',
                            'menu'   => 'hr',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'CRM',
                'module'    => 'bpms',
                'sub_menus' => [
                    [
                        'title' => 'فروش',
                        'icon'  => 'si-phone-r',
                        'url'   => safe_route('bpms.workflow.toScreen', [
                            'type' => 'sale',
                        ]),
                        'module'     => 'bpms',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title' => 'پیگیری مشتری',
                        'icon'  => 'si-heart-r',
                        'url'   => safe_route('bpms.workflow.toScreen', [
                            'type' => 'bpms',
                        ]),
                        'module'     => 'bpms',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title' => 'درخواست‌ها',
                        'icon'  => 'si-receipt-r',
                        'url'   => safe_route('bpms.workflow.toScreen', [
                            'type' => 'request',
                        ]),
                        'module'     => 'bpms',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => safe_route('gamification-reports'),
                        'module'     => 'bpms',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'bpms',
                            'menu'   => 'bpms',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'گیمیفیکیشن',
                'module'    => 'gamification',
                'sub_menus' => [
                    [
                        'title'      => 'واحد‌های امتیازی',
                        'icon'       => 'si-star-r',
                        'url'        => safe_route('gamification.unit.list'),
                        'module'     => 'unit',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'نشان‌ها',
                        'icon'       => 'si-award-r',
                        'url'        => safe_route('gamification.badge.list'),
                        'module'     => 'badge',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'هدایا',
                        'icon'       => 'si-gift-r',
                        'url'        => safe_route('gamification.gift.list'),
                        'module'     => 'gift',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => safe_route('gamification-reports'),
                        'module'     => 'gamification',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'gamification',
                            'menu'   => 'gamification',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                ],
            ],
            [
                'title'     => 'پرسشنامه هوشمند',
                'module'    => 'survey',
                'sub_menus' => [
                    [
                        'title'      => 'پرسشنامه‌ها',
                        'icon'       => 'si-comment-2-question-r',
                        'url'        => safe_route('survey.list'),
                        'module'     => 'survey',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title'      => 'پاسخنامه‌ها',
                        'icon'       => 'si-comments-2-r',
                        'url'        => safe_route('survey.answer.list'),
                        'module'     => 'survey',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'کاندیدا‌ها',
                        'icon'       => 'si-box-r',
                        'url'        => safe_route('survey.candidate.list'),
                        'module'     => 'survey',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'survey',
                            'menu'   => 'survey',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'پیام‌رسان',
                'module'    => 'messenger',
                'sub_menus' => [
                    [
                        'title'      => 'گفتگوهای من',
                        'icon'       => 'si-comment-dots-r',
                        'url'        => '#',
                        'module'     => 'messenger',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title'      => 'مدیریت گفتگوها',
                        'icon'       => 'si-comments-r',
                        'url'        => '#',
                        'module'     => 'messenger',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'ریپورت‌های کاربران',
                        'icon'       => 'si-alert-octagon-r',
                        'url'        => '#',
                        'module'     => 'messenger',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'گزارشات',
                        'icon'       => 'si-chart-line-r',
                        'url'        => '#',
                        'module'     => 'messenger',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title' => 'تنظیمات',
                        'icon'  => 'si-gear-2-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'messenger',
                            'menu'   => 'messenger',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Manager,
                    ],
                ],
            ],
            [
                'title'     => 'پروژه‌ها',
                'module'    => 'portfolio',
                'sub_menus' => [
                    [
                        'title'      => 'نمونه کارها',
                        'icon'       => 'si-devices-r',
                        'url'        => safe_route('portfolio.list'),
                        'module'     => 'portfolio',
                        'min_access' => RoleLevel::Reader,
                    ],
                ],
            ],
            auth()->user()->hasPosition('platform_owner') ? [
                'title'     => 'پلتفرم',
                'module'    => 'platform',
                'sub_menus' => [
                    [
                        'title' => 'تنظیمات پروژه',
                        'icon'  => 'si-chart-line-r',
                        'url'   => safe_route('core.setting', [
                            'module' => 'platform',
                            'menu'   => 'platform',
                        ]),
                        'module'     => 'core',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'تنظیمات سرویس‌ها',
                        'icon'       => 'si-gear-2-r',
                        'url'        => safe_route('platform.services.setting'),
                        'module'     => 'platform',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'تنظیمات ظاهری',
                        'icon'       => 'si-brush-r',
                        'url'        => safe_route('platform.theme.list'),
                        'module'     => 'platform',
                        'min_access' => RoleLevel::Editor,
                    ],
                    [
                        'title'      => 'آیکون‌ها',
                        'icon'       => 'si-sticker-r',
                        'url'        => safe_route('platform.icon.list'),
                        'module'     => 'platform',
                        'min_access' => RoleLevel::Reader,
                    ],
                    [
                        'title'      => 'ایونت‌ها',
                        'icon'       => 'si-fire-r',
                        'url'        => safe_route('platform.event.list'),
                        'module'     => 'platform',
                        'min_access' => RoleLevel::Author,
                    ],
                    [
                        'title' => 'درون‌ریز وردپرس',
                        'icon'  => 'si-import-3-r',
                        'url'   => safe_route('core.wp.importer', [
                            'menu' => 'platform',
                        ]),
                        'module'     => 'wpimporter',
                        'min_access' => RoleLevel::Supervisor,
                    ],
                    [
                        'title'      => 'مدیریت ماژول‌ها',
                        'icon'       => 'si-modules-r',
                        'url'        => safe_route('platform.module.list'),
                        'module'     => 'platform',
                        'min_access' => RoleLevel::Manager,
                    ],
                    [
                        'title'      => 'مانیتورینگ',
                        'icon'       => 'si-activity-r',
                        'url'        => safe_route('platform.monitoring.management'),
                        'module'     => 'platform',
                        'min_access' => RoleLevel::Reader,
                    ],
                    modules('switcher') ? [
                        'title'      => 'سوییچر',
                        'icon'       => 'si-server-r',
                        'url'        => safe_route('core.switcher.index'),
                        'module'     => 'switcher',
                        'min_access' => RoleLevel::Supervisor,
                    ] : [],
                ],
            ] : [],
        ];

        return array_filter($menus);
    }

    public function getActiveModules(): array
    {
        return modules()->keyBy('slug')->toArray();
    }

    public function processSubMenus(array $subMenus, array $activeModules): array
    {
        $filteredSubMenus = [];
        $isMenuExpand     = false;

        foreach ($subMenus as $subMenu) {
            if (empty($subMenu) || !isset($subMenu['url']) || !isset($activeModules[$subMenu['module']])) {
                continue;
            }

            $isSubMenuActive = $this->isSubMenuActive($subMenu['url']);

            if ($this->hasMinAccess($subMenu['min_access'], $subMenu['module'])) {
                $filteredSubMenus[] = $subMenu + [
                    'is_menu_expanded' => $isSubMenuActive,
                ];
            }
            $isMenuExpand = $isMenuExpand || $isSubMenuActive;
        }

        return [$filteredSubMenus, $isMenuExpand];
    }

    public function expandDefaultMenu(array $filteredMenus, array $activeModules): array
    {
        $defaultModuleExpanded = Arr::first($activeModules, static fn ($module) => $module['is_expanded']);

        return Arr::map($filteredMenus, static function ($menu) use ($defaultModuleExpanded) {
            if ($defaultModuleExpanded) {
                if ($menu['module'] === $defaultModuleExpanded['slug']) {
                    $menu['is_menu_expanded'] = true;
                }
            } else {
                $menu['is_menu_expanded'] = $menu['default_menu_expanded'] ?? false;
            }

            return $menu;
        });
    }

    private function isSubMenuActive(string $url): bool
    {
        $parsedUrl = parse_url($url, PHP_URL_PATH);
        if (!$parsedUrl) {
            return false;
        }
        $path        = trim($parsedUrl, '/');
        $queryString = [];
        parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $queryString);

        return request()->path() === $path && $this->arraysAreEqual(request()->query(), $queryString);
    }

    private function arraysAreEqual(array $array1, array $array2): bool
    {
        $this->sortArrayRecursive($array1);
        $this->sortArrayRecursive($array2);

        return json_encode($array1) === json_encode($array2);
    }

    private function sortArrayRecursive(array &$array): void
    {
        foreach ($array as &$value) {
            if (\is_array($value)) {
                $this->sortArrayRecursive($value);
            }
        }
        ksort($array);
    }

    private function hasMinAccess(RoleLevel $minAccess, string $module): bool
    {
        return has_min_access($minAccess, $module);
    }
}
