<?php

namespace App;

use App\Core\Access\Enums\RoleLevel;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\SuperType\Repositories\SuperTypeRepository;
use App\Modules\LMS\Faculty\Enums\FacultyType;

class MenuProcessor
{
    private static ?MenuProcessor $instance = null;
    private array $activeModules;
    private array $filteredMenus = [];
    private array $menus;
    private int $lmsSuperType;

    private function __construct()
    {
        $this->lmsSuperType = resolve(SuperTypeRepository::class)->where('entity_type', '=', 'lms_products')->count();
        $this->menus = $this->getMenus();
        $this->activeModules = $this->getActiveModules();
        $this->ensurePlatformModule();
        $this->processMenus();
    }

    public static function getInstance(): MenuProcessor
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function getMenus(): array
    {
        return [
            [
                'module_name' => 'core',
                'sub_menus' => [
                    ['icon' => 'si-chart-column-r', 'title' => 'داشبوردها', 'url' => safe_route('dashboard.manager.list'), 'sub_module' => 'bi', 'min_access' => RoleLevel::Manager],
                    ['icon' => 'si-user-r', 'title' => 'کاربران', 'url' => safe_route('core.user.list'), 'sub_module' => 'user', 'min_access' => RoleLevel::Manager],
                    ['icon' => 'si-folder-open-r', 'title' => 'فایل منیجر', 'url' => safe_route('core.file.manager.list'), 'min_access' => RoleLevel::Reader],
                    ['icon' => 'si-user-square-r', 'title' => 'پرسونا', 'url' => safe_route('core.persona.list'), 'sub_module' => 'persona', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-link-2-r', 'title' => 'لینک شورتنر', 'url' => safe_route('core.shortlink.list', ['tab' => 'manually']), 'sub_module' => 'shortlink', 'min_access' => RoleLevel::Reader],
                    //        ["icon" => "si-calendar-note-r", "title" => "تقویم کاری", "url" => safe_route('core.work.calendar'), 'sub_module' => 'calendar', 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-map-view-r', 'title' => 'آدرس ها', 'url' => safe_route('core.location.address.list'), 'sub_module' => 'location', 'min_access' => RoleLevel::Manager],
                    ['icon' => 'si-credit-card-r', 'title' => 'حساب های بانکی', 'url' => safe_route('core.bank.account.list'), 'sub_module' => 'bank', 'min_access' => RoleLevel::Manager],
                    ['icon' => 'si-layers-r', 'title' => 'برند ها', 'url' => safe_route('core.brand.list'), 'min_access' => RoleLevel::Manager],
                    ['icon' => 'si-megaphone-r', 'title' => 'نوتیفیکیشن', 'url' => safe_route('core.eventNotification.list'), 'sub_module' => 'notification', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-megaphone-r', 'title' => 'اعلامیه‌ها', 'url' => safe_route('core.announcement.list'), 'sub_module' => 'announcement', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-shuffle-r', 'title' => 'مدیریت فرایند', 'url' => safe_route('bpms.workflow.list'), 'sub_module' => 'bpms', 'min_access' => RoleLevel::Manager],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => safe_route('core.reports'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'core', 'menu' => 'core']), 'min_access' => RoleLevel::Manager],

                ],
            ],
            [
                'module_name' => 'cms',
                'sub_menus' => [
                    ['icon' => 'si-chart-bar-r', 'title' => 'مقالات', 'url' => safe_route('cms.post.list'), 'min_access' => RoleLevel::Reader],
                    ['icon' => 'si-calendar-r', 'title' => 'تقویم محتوا', 'url' => safe_route('cms.content.calendar.list'), 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-comment-2-dots-r', 'title' => 'نظرات', 'url' => safe_route('core.comment.list', ['et' => 'cms_posts', 'menu' => 'cms']), 'min_access' => RoleLevel::Reader],
                    ['icon' => 'si-anchor-r', 'title' => 'قلاب ها', 'url' => safe_route('cms.hook.list'), 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-elements-2-r', 'title' => 'دسته بندی ها', 'url' => safe_route('core.term.list', ['type' => 'category', 'module' => 'cms', 'et' => 'cms_posts']), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => safe_route('cms.reports'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'cms', 'menu' => 'cms']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'shop',
                'sub_menus' => [
                    ['icon' => 'si-shopping-cart-2-r', 'title' => 'محصولات', 'url' => safe_route('shop.product.list', ['has_inventory' => true]), 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-elements-2-r', 'title' => 'دسته بندی ها', 'url' => safe_route('core.term.list', ['module' => 'shop', 'type' => 'category', 'menu' => 'shop', 'et' => 'shop_products']), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-shopping-bag-2-r', 'title' => 'سفارشات', 'url' => safe_route('shop.order.list', ['csi' => ['start', 'middle']]), 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-stack-r', 'title' => 'وضعیت های سفارشی', 'url' => safe_route('core.custom-status.list', ['et' => 'shop_orders', 'menu' => 'shop']), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'shop', 'menu' => 'shop']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'lms',
                'sub_menus' => [
                    ["icon" => "si-video-queue-r", "title" => "محصولات", "url" => safe_route('lms.product.list'), 'sub_module' => 'product', 'min_access' => RoleLevel::Editor],
                    ($this->lmsSuperType > 0 ? ["icon" => "si-route-r", "title" => "مسیر شغلی", "url" => safe_route('lms.career-path.list'), 'sub_module' => 'product', 'min_access' => RoleLevel::Supervisor] : []),
                    ["icon" => "si-user-square-r", "title" => "دانشجویان", "url" => safe_route('lms.enrollment.list'), 'sub_module' => 'enrollment', 'min_access' => RoleLevel::Author],
                    ["icon" => "si-comment-2-question-r", "title" => "تمرین‌ها", "url" => safe_route('core.quiz.list', ['entity_type' => 'lms_product_items', 'type' => 'descriptive', 'menu' => 'lms']), 'sub_module' => 'quiz', 'min_access' => RoleLevel::Reader],
                    ["icon" => "si-list-unordered-4-r", "title" => "آزمون‌ها", "url" => safe_route('core.quiz.list', ['entity_type' => 'lms_product_items', 'type' => 'multi_choice', 'menu' => 'lms']), 'sub_module' => 'quiz', 'min_access' => RoleLevel::Reader],
                    ["icon" => "si-book-queue-r", "title" => "پاسخ نامه‌ها", "url" => safe_route('core.quiz.answersheet.list', ['menu' => 'lms']), 'sub_module' => 'quiz', 'min_access' => RoleLevel::Reader],
                    ['icon' => 'si-layers-r', 'title' => 'لیست آثار', 'url' => safe_route('lms.opus.list', ['entity_type' => 'lms_product_opus', 'type' => 'descriptive', 'menu' => 'lms']), 'sub_module' => 'lms', 'min_access' => RoleLevel::Reader],
                    ["icon" => "si-globe-r", "title" => "هیئت علمی", "url" => safe_route('lms.faculty.list', ['type' => strtolower(FacultyType::Teacher->name)]), 'sub_module' => 'faculty', 'min_access' => RoleLevel::Editor],
                    ["icon" => "si-activity-r", "title" => "کنترل کیفیت", "url" => safe_route('lms-qc-list'), 'sub_module' => 'qc', 'min_access' => RoleLevel::Editor],
                    ["icon" => "si-comment-dots-r", "title" => "ریویوها", "url" => safe_route('lms.review.list'), 'sub_module' => 'qc', 'min_access' => RoleLevel::Editor],
                    ["icon" => "si-shield-check-r", "title" => "مدارک", "url" => safe_route('lms-document-list'), 'sub_module' => 'qc', 'min_access' => RoleLevel::Supervisor],
                    ["icon" => "si-elements-2-r", "title" => "دسته بندی ها", "url" => safe_route('core.term.list', ['type' => 'category', 'module' => 'lms', 'et' => 'lms_products']), 'min_access' => RoleLevel::Supervisor],
                    ["icon" => "si-chart-line-r", "title" => "گزارشات", "url" => safe_route('lms-reports'), 'min_access' => RoleLevel::Supervisor],
                    ["icon" => "si-gear-2-r", "title" => "تنظیمات", "url" => safe_route('core.setting', ['module' => 'lms', 'menu' => 'lms']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'hlms',
                'sub_menus' => [
                    ['icon' => 'si-video-queue-r', 'title' => 'دوره ها', 'url' => safe_route('hlms.course.list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-user-square-r', 'title' => 'دانش پذیران', 'url' => safe_route('hlms.subscription.list'), 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-comments-2-r', 'title' => 'پاسخنامه ها', 'url' => safe_route('hlms.answersheet.list', ['type' => QuestionType::Descriptive->value]), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => '#', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'hlms', 'menu' => 'hlms']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'support',
                'sub_menus' => [
                    ['icon' => 'si-comments-r', 'title' => 'تاپیک ها', 'url' => safe_route('support.topic.list'), 'min_access' => RoleLevel::Reader],
                    ['icon' => 'si-modules-r', 'title' => 'جامعه ها', 'url' => safe_route('support.community.list'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-elements-2-r', 'title' => 'دسته بندی ها', 'url' => safe_route('core.term.list', ['type' => 'category', 'module' => 'support', 'et' => 'support_topics']), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => safe_route('support.reports'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'support', 'menu' => 'support']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'marketing',
                'sub_menus' => [
                    ['icon' => 'si-crosshair-r', 'title' => 'کمپین ها', 'url' => safe_route('marketing.campaign.list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-image-3-r', 'title' => 'جایگاه های پروموشن', 'url' => safe_route('marketing.promotion-position.list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-user-circle-r', 'title' => 'باشگاه مشتریان', 'url' => '#', 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-google', 'title' => 'مدیریت سئو', 'url' => safe_route('marketing.seo.dashboard'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => '#', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'marketing', 'menu' => 'marketing']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'salesflow',
                'sub_menus' => [
                    ['icon' => 'si-shopping-cart-r', 'title' => 'سبد خرید', 'url' => safe_route('salesflow.cart.list'), 'sub_module' => 'cart', 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-procent-circle-r', 'title' => 'کدهای تخفیف', 'url' => safe_route('salesflow.coupon.list'), 'sub_module' => 'cart', 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-cash-r', 'title' => 'پرداخت ها', 'url' => safe_route('salesflow.payment.list'), 'sub_module' => 'payment', 'min_access' => RoleLevel::Supervisor],
                    //        ["icon" => "si-credit-card-outcome-r", "title" => "لینک پرداخت مستقیم", "url" => '', 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-arrow-swap-r', 'title' => 'درگاه ها', 'url' => safe_route('salesflow.gateway.list'), 'sub_module' => 'payment', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => '#', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'salesflow', 'menu' => 'salesflow']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'accounting',
                'sub_menus' => [
                    ['icon' => 'si-file-plus-r', 'title' => 'اسناد حسابداری', 'url' => safe_route('accounting.document.list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-share-r', 'title' => 'درختواره حساب‌ها', 'url' => safe_route('accounting.account.list'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => '#', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'accounting', 'menu' => 'accounting']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'okb',
                'sub_menus' => [
                    ['icon' => 'si-book-open-r', 'title' => 'پایگاه دانش', 'url' => safe_route('okb.topic.list'), 'min_access' => RoleLevel::Reader],
                    ['icon' => 'si-elements-2-r', 'title' => 'دسته بندی ها', 'url' => safe_route('core.term.list', ['module' => 'OKBTopic', 'type' => 'category', 'menu' => 'okb', 'et' => 'okb_topics']), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => safe_route('okb.reports'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'okb', 'menu' => 'okb']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                // TODO Need to refactor
                'module_name' => 'organization',
                'sub_menus' => [
                    ['icon' => 'si-home-r', 'title' => 'مدیریت سازمان‌ها', 'url' => safe_route('app.organization.list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-users-r', 'title' => 'ثبت نامی‌ها', 'url' => '#', 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-shopping-cart-2-r', 'title' => 'خرید جدید', 'url' => '#', 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => '#', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'organization', 'menu' => 'organization']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'hr',
                'sub_menus' => [
                    ['icon' => 'si-users-r', 'title' => 'کارکنان', 'url' => safe_route('hr.employees.list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-briefcase-r', 'title' => 'عناوین شغلی', 'url' => safe_route('hr.position.list'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-share-r', 'title' => 'چارت سازمانی', 'url' => safe_route('hr.organizational.chart.list'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-box-r', 'title' => 'تیم‌ها', 'url' => safe_route('hr.team.list'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-award-r', 'title' => 'شایستگی‌ها', 'url' => safe_route('hr.competency.list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-user-arrow-bottom-r', 'title' => 'پایگاه جذب', 'url' => safe_route('hr-recruitment-list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => safe_route('hr-reports'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'hr', 'menu' => 'hr']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'bpms',
                'menu_title' => 'CRM',
                'sub_menus' => [
                    ['icon' => 'si-phone-r', 'title' => 'فروش', 'url' => safe_route('bpms.workflow.toScreen', ['type' => 'sale']), 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-heart-r', 'title' => 'پیگیری مشتری', 'url' => safe_route('bpms.workflow.toScreen', ['type' => 'bpms']), 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-receipt-r', 'title' => 'درخواست‌ها', 'url' => safe_route('bpms.workflow.toScreen', ['type' => 'request']), 'min_access' => RoleLevel::Reader],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => safe_route('gamification-reports'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'bpms', 'menu' => 'bpms']), 'min_access' => RoleLevel::Manager]
                ],
            ],
            [
                'module_name' => 'gamification',
                'sub_menus' => [
                    ['icon' => 'si-star-r', 'title' => 'واحد‌های امتیازی', 'url' => safe_route('gamification.unit.list'), 'sub_module' => 'unit', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-award-r', 'title' => 'نشان‌ها', 'url' => safe_route('gamification.badge.list'), 'sub_module' => 'badge', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gift-r', 'title' => 'هدایا', 'url' => safe_route('gamification.gift.list'), 'sub_module' => 'gift', 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => safe_route('gamification-reports'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'gamification', 'menu' => 'gamification']), 'min_access' => RoleLevel::Supervisor],
                ],
            ],
            [
                'module_name' => 'survey',
                'sub_menus' => [
                    ['icon' => 'si-comment-2-question-r', 'title' => 'پرسشنامه‌ها', 'url' => safe_route('survey.list'), 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-comments-2-r', 'title' => 'پاسخنامه‌ها', 'url' => safe_route('survey.answer.list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-box-r', 'title' => 'کاندیدا‌ها', 'url' => safe_route('survey.candidate.list'), 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'survey', 'menu' => 'survey']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'messenger',
                'sub_menus' => [
                    ['icon' => 'si-comment-dots-r', 'title' => 'گفتگوهای من', 'url' => '', 'min_access' => RoleLevel::Reader],
                    ['icon' => 'si-comments-r', 'title' => 'مدیریت گفتگوها', 'url' => '', 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-alert-octagon-r', 'title' => 'ریپورت‌های کاربران', 'url' => '', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-chart-line-r', 'title' => 'گزارشات', 'url' => '', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات', 'url' => safe_route('core.setting', ['module' => 'messenger', 'menu' => 'messenger']), 'min_access' => RoleLevel::Manager],
                ],
            ],
            [
                'module_name' => 'portfolio',
                'sub_menus' => [
                    ['icon' => 'si-devices-r', 'title' => 'نمونه کارها', 'url' => safe_route('portfolio.list'), 'min_access' => RoleLevel::Reader],
                ],
            ],
            [
                'module_name' => 'platform',
                'sub_menus' => [
                    ['icon' => 'si-chart-line-r', 'title' => 'تنظیمات پروژه', 'url' => safe_route('core.setting', ['module' => 'platform', 'menu' => 'platform']), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-gear-2-r', 'title' => 'تنظیمات سرویس‌ها', 'url' => safe_route('platform.services.setting'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-brush-r', 'title' => 'تنظیمات ظاهری', 'url' => safe_route('platform.theme.list'), 'min_access' => RoleLevel::Editor],
                    ['icon' => 'si-sticker-r', 'title' => 'آیکون‌ها', 'url' => safe_route('platform.icon.list'), 'min_access' => RoleLevel::Reader],
                    ['icon' => 'si-fire-r', 'title' => 'ایونت‌ها', 'url' => safe_route('platform.event.list'), 'min_access' => RoleLevel::Author],
                    ['icon' => 'si-import-3-r', 'title' => 'درون‌ریز وردپرس', 'url' => safe_route('core.wp.importer', ['menu' => 'platform']), 'sub_module' => 'wpimporter', 'min_access' => RoleLevel::Supervisor],
                    ['icon' => 'si-modules-r', 'title' => 'مدیریت ماژول‌ها', 'url' => safe_route('platform.module.list'), 'min_access' => RoleLevel::Manager],
                    ['icon' => 'si-activity-r', 'title' => 'مانیتورینگ', 'url' => safe_route('platform.monitoring.management'), 'min_access' => RoleLevel::Reader],
                    modules('switcher') ? ["icon" => "si-server-r", "title" => "سوییچر", "url" => safe_route('core.switcher.index'), 'sub_module' => 'switcher', 'min_access' => RoleLevel::Supervisor] : [],
                ],
            ],
        ];
    }

    private function getActiveModules(): array
    {
        return modules()->keyBy('slug')->toArray();
    }

    private function ensurePlatformModule(): void
    {
        if (! isset($this->activeModules['platform'])) {
            $this->activeModules['platform'] = [
                'name_fa' => 'پلتفرم',
                'is_active' => true,
                'is_expanded' => false,
            ];
        }
    }

    private function processMenus(): void
    {
        foreach ($this->menus as $menu) {
            if ($this->shouldSkipMenu($menu['module_name'])) {
                continue;
            }

            $item = $this->getItem($menu);
            if (! $item) {
                continue;
            }

            $this->setMenuExpansion($menu['module_name'], $item);

            $filteredSubMenus = $this->filterSubMenus($menu['module_name'], $menu['sub_menus']);

            if ($this->isMenuActive($menu['module_name'], $item)) {
                $this->filteredMenus[$menu['module_name']] = [
                    'item' => $item,
                    'sub_menus' => $filteredSubMenus,
                ];
            }
        }
    }

    private function shouldSkipMenu(string $menuTitle): bool
    {
        return $menuTitle === 'platform' && ! auth()->user()->hasPosition('platform_owner');
    }

    private function getItem(array $menu): ?array
    {
        $item = $this->activeModules[$menu['module_name']] ?? null;

        if (isset($menu['menu_title']) && $item) {
            $item['name_fa'] = $menu['menu_title'];
        }

        return $item;
    }

    private function setMenuExpansion(string $menuTitle, ?array &$item): void
    {
        $item['is_menu_expanded'] = $this->isMenuExpanded($menuTitle, $item);
    }

    private function isMenuExpanded(string $menuTitle, ?array $item): bool
    {
        return (! request()->has('module') && ! request()->has('menu') && request()->segment(1) == ($menuTitle ?? ''))
            || request()->get('module') == ($menuTitle ?? '')
            || request()->get('menu') == ($menuTitle ?? '')
            || (! is_null($item) && $item['is_expanded']);
    }

    private function filterSubMenus(string $menuTitle, array $subMenus): array
    {
        $filteredSubMenus = [];
        foreach ($subMenus as $menu) {
            if (! isset($menu['url'])) {
                continue;
            }

            if ($this->shouldSkipSubMenu($menu, $menuTitle)) {
                continue;
            }

            $menu['is_menu_expanded'] = $this->isSubMenuExpanded($menu, $menuTitle);
            $filteredSubMenus[] = $menu;
        }
        return $filteredSubMenus;
    }

    private function shouldSkipSubMenu(array $menu, string $menuTitle): bool
    {
        return (isset($menu['sub_module']) && ! $this->isModuleActive($menu['sub_module']))
            || (isset($menu['min_access']) && ! $this->hasMinAccess($menu['min_access'], $menu['sub_module'] ?? $menuTitle));
    }

    private function isModuleActive(string $module): bool
    {
        return isset($this->activeModules[$module]) && $this->activeModules[$module]['is_active'];
    }

    private function hasMinAccess(RoleLevel $accessLevel, string $module): bool
    {
        return has_min_access($accessLevel, $module);
    }

    private function isSubMenuExpanded(array $menu, string $menuTitle): bool
    {
        return request()->fullUrl() == $menu['url']
            || ((request()->get('module') == $menuTitle || request()->get('menu') == $menuTitle)
                && request()->url() == strtok($menu['url'], '?'))
            || (! request()->has('module') && ! request()->has('menu') && request()->url() == strtok($menu['url'], '?'));
    }

    private function isMenuActive(string $menuTitle, ?array $item): bool
    {
        return ! is_null($item) && $item['is_active'] && has_access('menu', $menuTitle);
    }

    public function getFilteredMenus(): array
    {
        return $this->filteredMenus;
    }
}
