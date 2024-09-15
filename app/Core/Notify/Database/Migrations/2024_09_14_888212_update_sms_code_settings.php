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

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        DB::table('core_settings')
            ->whereIn(
                'key',
                [
                    'is_enabled_check_sms_code_command',
                    'time_check_for_new_sms_code',
                    'default_reply_sms_code_text',
                    'duplicate_reply_sms_code_text',
                ]
            )
            ->update([
                         'module' => 'marketing',
                     ])
        ;
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->whereIn(
                'key',
                [
                    'is_enabled_check_sms_code_command',
                    'time_check_for_new_sms_code',
                    'default_reply_sms_code_text',
                    'duplicate_reply_sms_code_text',
                ]
            )
            ->update([
                         'module' => 'bpms',
                     ])
        ;
    }
};
