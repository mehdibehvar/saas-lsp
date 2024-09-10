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

return new class () extends Migration {
    public function up(): void
    {
        DB::table('core_settings')
            ->whereIn(
                'key',
                [
                    'name',
                    'short_name',
                    'description',
                    'start_url',
                    'display',
                    'background_color',
                    'theme_color',
                    'orientation',
                    'scope',
                    'lang',
                    'dir',
                    'icon-192',
                    'icon-192-maskable',
                    'icon-512',
                    'icon-512-maskable',
                ]
            )
            ->update(
                [
                    'key' => DB::raw("CONCAT('pwa_', `key`)"),
                ]
            )
        ;
    }

    public function down(): void
    {
    }
};
