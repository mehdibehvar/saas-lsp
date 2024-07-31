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
    public function up(): void
    {
        $existRowDefault = DB::table('core_settings')
            ->where('key', 'default_reply_sms_code_text')
            ->exists()
        ;

        if (!$existRowDefault) {
            DB::table('core_settings')->insert([
                'key'    => 'default_reply_sms_code_text',
                'module' => 'bpms',
                'title'  => 'متن پیشفرض پاسخ پیامک به کاربر',
                'type'   => SettingType::TextArea->value,
                'value'  => 'کاربر گرامی پیامک شما با موفقیت دریافت شد',
            ]);
        }

        $existRowTime = DB::table('core_settings')
            ->where('key', 'duplicate_reply_sms_code_text')
            ->exists()
        ;

        if (!$existRowTime) {
            DB::table('core_settings')->insert([
                'key'    => 'duplicate_reply_sms_code_text',
                'module' => 'bpms',
                'type'   => SettingType::TextArea->value,
                'title'  => 'متن پاسخ پیامک تکراری به کاربر',
                'value'  => 'کاربر گرامی درخواست شما قبلا دریافت شده است و به زودی پیگیری خواهد شد',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', 'default_reply_sms_code_text')
            ->delete()
        ;
        DB::table('core_settings')
            ->where('key', 'duplicate_reply_sms_code_text')
            ->delete()
        ;
    }
};
