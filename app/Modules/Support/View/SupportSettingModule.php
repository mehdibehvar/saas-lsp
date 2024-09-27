<?php

namespace App\Modules\Support\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Contracts\ModuleSettings;

class SupportSettingModule implements ModuleSettings
{
    public function tabs(): array
    {
        return [
            ['title' => 'تنظیمات اطلاع رسانی'],
        ];
    }

    public function content(): string
    {
        $module = 'support';
        $supportNotificationsOptions = json_decode(setting('support_notifications', "[]"), true);

        return WebResponse::viewRender(
            'modules.support.content_settings',
            compact('supportNotificationsOptions', 'module')
        );
    }
}
