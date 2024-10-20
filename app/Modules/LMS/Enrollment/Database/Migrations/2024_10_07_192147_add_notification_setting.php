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
use App\Modules\LMS\Enrollment\Services\EventNotificationViewManager;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    public const MODULE = 'lms';

    public const KEY = 'lms_notifications';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('core_settings')
            ->updateOrInsert(
                [
                    'key' => self::KEY,
                ],
                [
                    'module' => self::MODULE,
                    'type'   => SettingType::Json,
                    'hidden' => true,
                    'tab'    => json_encode([
                        'title' => 'تنظیمات اطلاع رسانی',
                        'slug'  => 'content',
                    ]),
                    'value' => json_encode($this->getDefaultValue()),
                ]
            )
        ;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', self::KEY)
            ->delete()
        ;
    }

    private function getDefaultValue(): array
    {
        return [
            'setting' => [
                'customService' => [
                    'className' => EventNotificationViewManager::class,
                    'params'    => ['after_test_result', 'after_user_registered', 'course_complete_notification'],
                ],
            ],
        ];
    }
};
