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
    public function up(): void
    {
        DB::table('core_settings')
            ->updateOrInsert(
                [
                    'key' => '_env_sms_verification_code_pattern_key',
                ],
                [
                    'module'  => 'platform.services',
                    'hidden'  => 1,
                    'payload' => json_encode([
                        'is_ltr' => 1,
                    ]),
                    'type'        => SettingType::Text,
                    'title'       => 'کلید الگوی اعتبارسنجی پیامک',
                    'value'       => null,
                    'description' => 'جهت تعریف متغیر های الگو طبق این استاندارد عمل کنید که اسم متغیرها با کلمه variable شروع میشوند و به ترتیب یک عدد به آخر آن اضافه شود. به عنوان مثال: variable1, variable2, ...',
                ]
            )
        ;
    }

    public function down(): void
    {
    }
};
