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

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    public function up(): void
    {
        Setting::query()->updateOrCreate(
            ['key' => 'png_logo_url'],
            [
                'module' => 'platform',
                'hidden' => 1,
                'type' => SettingType::File,
                'title' => 'لوگو کامل وبسایت (با فرمت PNG)',
                'payload' => ['icon' => 'si-image'],
            ]
        );
    }

    public function down(): void
    {
    }
};
