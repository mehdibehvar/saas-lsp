<?php

namespace App\Core\BPMS\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\Http\Filters\SmsCodeFilter;
use App\Core\Platform\Contracts\ModuleSettings;

class BPMSSettingModule implements ModuleSettings
{
    public function tabs(): array
    {
        return [
            ['title' => 'کدهای پیامکی'],
        ];
    }

    public function content(): string
    {
        $module = 'crm';
        $smsCodes = (new SmsCodeFilter())
            ->select()
            ->with(['entity'])
            ->latest()
            ->get();

        return WebResponse::viewRender(
            'modules.bpms.content-setting',
            compact('smsCodes', 'module')
        );
    }
}
