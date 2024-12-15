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
use Illuminate\Support\Facades\DB;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class() extends OneTimeOperation {
    protected bool $async = false;

    protected string $queue = 'default';

    protected ?string $tag = null;

    public function process(): void
    {
        DB::table('core_settings')->updateOrInsert(
            [
                'key' => 'support_notifications',
            ],
            [
                'module' => 'support',
                'type'   => SettingType::Json,
                'hidden' => true,
                'tab'    => json_encode([
                    'title' => 'تنظیمات اطلاع رسانی',
                    'slug'  => 'content',
                ]),
            ]
        );
    }
};
