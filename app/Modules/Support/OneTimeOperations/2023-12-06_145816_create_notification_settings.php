<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class extends OneTimeOperation {
    protected bool $async = false;

    protected string $queue = 'default';

    protected ?string $tag = null;

    public function process(): void
    {
        Setting::query()
            ->firstOrCreate(
                ['key' => 'support_notifications'],
                [
                    'module' => 'support',
                    'type' => SettingType::Json,
                    'hidden' => true,
                ]
            );
    }
};
