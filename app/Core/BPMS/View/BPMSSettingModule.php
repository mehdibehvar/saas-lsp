<?php

namespace App\Core\BPMS\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\Http\Filters\SmsCodeFilter;
use App\Core\Notify\Repositories\SmsCodeRepository;
use App\Core\Platform\Contracts\ModuleSettings;

class BPMSSettingModule implements ModuleSettings
{

    public function __construct(public SmsCodeRepository $smsCodeRepository)
    {
    }

    public function tabs(): array
    {
        return [
            [
                'title' => 'کدهای پیامکی',
                'tab'=> 'sms-code'
            ],
        ];
    }

    public function content(): string
    {
        $module = 'bpms';
        $smsCodes = $this->smsCodeRepository
            ->latest()
            ->get()
        ;

        return WebResponse::viewRender(
            'modules.bpms.content-setting',
            compact('smsCodes', 'module')
        );
    }
}
