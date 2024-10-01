<?php

declare(strict_types=1);

use App\Core\Platform\Enums\SettingType;
use Illuminate\Support\Facades\DB;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class() extends OneTimeOperation
{
    protected bool $async = false;

    protected string $queue = 'default';

    protected ?string $tag = null;

    public function process(): void
    {
        DB::table('settings')->updateOrInsert(
            [
                'key' => 'support_notifications',
            ],
            [
                'module' => 'support',
                'type' => SettingType::Json,
                'hidden' => true,
                'tab' => json_encode([
                    'title' => 'تنظیمات اطلاع رسانی',
                    'slug' => 'content',
                ]),
            ]
        );
    }
};
