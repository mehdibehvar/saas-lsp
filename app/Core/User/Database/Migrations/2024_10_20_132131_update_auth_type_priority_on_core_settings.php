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

return new class extends Migration {
    public const KEY = 'auth_type_priority';

    public function up(): void
    {
        DB::table('core_settings')->updateOrInsert(
            [
                'key' => self::KEY,
            ],
            [
                'module'  => 'platform',
                'hidden'  => 1,
                'type'    => SettingType::Radio,
                'title'   => 'اولویت اول نحوه ورود',
                'options' => json_encode([
                    'password' => 'رمز عبور ثابت',
                    'otp'      => 'کد یکبار مصرف',
                ]),
                'value' => 'otp',
                'tab'   => json_encode(
                    [
                        'title' => 'تنظیمات احراز هویت',
                        'slug'  => 'authenticate',
                    ]
                ),
            ]
        );
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', '=', self::KEY)
            ->delete()
        ;
    }
};
