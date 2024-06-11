<?php

declare(strict_types=1);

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

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        $existRowEnabled = DB::table('core_settings')
            ->where('key', 'is_enabled_check_sms_code_command')
            ->exists();

        if (!$existRowEnabled) {
            DB::table('core_settings')->insert([
                'key' => 'is_enabled_check_sms_code_command',
                'module' => 'bpms',
                'title' => 'فعالسازی بررسی کدهای پیامکی',
                'type' => SettingType::Radio->value,
                'options' => json_encode(['0' => 'خیر', '1' => 'بله']),
                'value' => '0',
            ]);
        }

        $existRowTime = DB::table('core_settings')
            ->where('key', 'time_check_for_new_sms_code')
            ->exists();

        if (!$existRowTime) {
            DB::table('core_settings')->insert([
                'key' => 'time_check_for_new_sms_code',
                'module' => 'bpms',
                'type' => SettingType::Number->value,
                'payload' => json_encode(['is_ltr' => 1]),
                'title' => 'مدت زمان چک کردن پیام‌های جدید (به دقیقه)',
                'value' => 1,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', 'time_check_for_new_sms_code')
            ->delete();
        DB::table('core_settings')
            ->where('key', 'is_enabled_check_sms_code_command')
            ->delete();
    }
};
