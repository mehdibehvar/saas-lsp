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

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    public const MODULE = 'core';

    protected array $settings = [
        'ci_phone' => [
            'type'    => SettingType::Text,
            'title'   => 'شماره تماس',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_mobile' => [
            'type'    => SettingType::Text,
            'title'   => 'شماره همراه',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_fax' => [
            'type'    => SettingType::Text,
            'title'   => 'شماره فکس',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_email' => [
            'type'    => SettingType::Text,
            'title'   => 'آدرس ایمیل',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_website' => [
            'type'    => SettingType::Text,
            'title'   => 'آدرس وب‌سایت',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_additional_info' => [
            'type'  => SettingType::TextArea,
            'title' => 'اطلاعات تکمیلی',
        ],
        'ci_instagram' => [
            'type'    => SettingType::Text,
            'title'   => 'آدرس صفحه اینستاگرام',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_telegram' => [
            'type'    => SettingType::Text,
            'title'   => 'آدرس کانال تلگرام',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_whatsapp' => [
            'type'    => SettingType::Text,
            'title'   => 'شماره واتس‌اپ',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_linkedin' => [
            'type'    => SettingType::Text,
            'title'   => 'آدرس صفحه لینکدین',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_twitter' => [
            'type'    => SettingType::Text,
            'title'   => 'آدرس صفحه توییتر',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_address' => [
            'type'  => SettingType::Text,
            'title' => 'آدرس کامل پستی',
        ],
        'ci_postal_code' => [
            'type'    => SettingType::Text,
            'title'   => 'کد پستی',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_location_latitude' => [
            'type'    => SettingType::Text,
            'title'   => 'عرض جغرافیایی',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_location_longitude' => [
            'type'    => SettingType::Text,
            'title'   => 'طول جغرافیایی',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_location_link' => [
            'type'    => SettingType::Text,
            'title'   => 'لینک نقشه (مثلاً گوگل مپ)',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_business_hours' => [
            'type'  => SettingType::Text,
            'title' => 'ساعات کاری',
        ],
        'ci_support_hours' => [
            'type'  => SettingType::Text,
            'title' => 'ساعات پشتیبانی',
        ],
        'ci_registration_number' => [
            'type'    => SettingType::Text,
            'title'   => 'شماره ثبت شرکت',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_tax_id' => [
            'type'    => SettingType::Text,
            'title'   => 'شناسه مالیاتی',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_slogan' => [
            'type'  => SettingType::Text,
            'title' => 'شعار کمپانی',
        ],
        'ci_short_description' => [
            'type'  => SettingType::TextArea,
            'title' => 'توضیح کوتاه درباره کمپانی',
        ],
        'ci_script1' => [
            'type'    => SettingType::TextArea,
            'title'   => 'اسکریپت یا کد مجوز اول',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_script2' => [
            'type'    => SettingType::TextArea,
            'title'   => 'اسکریپت یا کد مجوز دوم',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_script3' => [
            'type'    => SettingType::TextArea,
            'title'   => 'اسکریپت یا کد مجوز سوم',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
        'ci_script4' => [
            'type'    => SettingType::TextArea,
            'title'   => 'اسکریپت یا کد مجوز چهارم',
            'payload' => [
                'is_ltr' => 1,
            ],
        ],
    ];

    public function up(): void
    {
        foreach ($this->settings as $key => $setting) {
            DB::table('core_settings')->updateOrInsert(
                [
                    'key' => $key,
                ],
                $this->buildSettingData($setting)
            );
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->settings) as $key) {
            DB::table('core_settings')
                ->where('key', '=', $key)
                ->delete()
            ;
        }
    }

    /**
     * Build setting data for insertion or update.
     */
    protected function buildSettingData(array $setting): array
    {
        return [
            'module' => self::MODULE,
            'type'   => $setting['type'],
            'title'  => $setting['title'],
            'value'  => null,
            'tab'    => json_encode([
                'title' => 'اطلاعات شرکت',
                'slug'  => 'company_info',
            ]),
            'payload' => json_encode($setting['payload'] ?? []),
        ];
    }
};
