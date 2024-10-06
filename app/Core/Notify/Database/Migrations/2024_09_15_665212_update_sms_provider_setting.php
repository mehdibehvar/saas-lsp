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
                    'key' => '_env_sms_provider',
                ],
                [
                    'module'  => 'platform.services',
                    'hidden'  => 1,
                    'type'    => SettingType::Select->value,
                    'title'   => 'سرویس دهنده پیامک',
                    'options' => json_encode(
                        [
                            'kavenegar' => 'کاوه نگار',
                            'sms.ir'    => 'sms.ir',
                            'mediana'   => 'مدیانا',
                            'fake_sms'  => 'تست',
                        ]
                    ),
                    'value' => 'kavenegar',
                ]
            )
        ;
    }

    public function down(): void
    {
    }
};
