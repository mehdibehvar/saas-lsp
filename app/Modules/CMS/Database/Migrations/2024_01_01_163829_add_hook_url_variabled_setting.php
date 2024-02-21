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
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $panelUrl = Setting::query()->where('key', 'client_url')->first('value');

        Setting::query()->updateOrCreate([
            'key' => 'hook_url_variabled',
        ], [
            'module'  => 'cms',
            'type'    => SettingType::Text,
            'hidden' => 1,
            'payload' => [
                'is_ltr' => 1,
            ],
            'title' => sprintf(
                'آدرس صفحه لندینگ هوک ها بصورت %s (مثال: %s)',
                'variabled',
                'https://your-panel.com/hook/{{slug}}'
            ),
            'value' => sprintf('%s/hook/%s', $panelUrl, '{{slug}}'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Setting::query()
            ->where('key', '=', 'hook_url_variabled')
            ->delete()
        ;
    }
};
