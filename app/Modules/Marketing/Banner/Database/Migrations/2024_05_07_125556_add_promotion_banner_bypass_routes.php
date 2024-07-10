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

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    public function up(): void
    {
        Setting::query()->firstOrCreate([
            'key' => 'promotion_banner_bypass_routes',
        ], [
            'module'  => 'marketing',
            'type'    => SettingType::Json,
            'payload' => [
                'is_ltr' => 1,
            ],
            'title'       => 'عدم نمایش بنر پروموشن (بدون دامنه وارد کنید)',
            'value'       => null,
            'description' => 'Sample: (without base url)<br>["/panel/*", "/auth/login"]',
        ]);
    }

    public function down(): void
    {
        Setting::query()
            ->where('key', '=', 'promotion_banner_bypass_routes')
            ->delete()
        ;
    }
};
