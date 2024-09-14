<?php

namespace App\Core\Notify\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\Enums\SmsCodeTargetEvent;
use App\Core\Notify\Repositories\SmsCodeConfigRepository;
use Illuminate\Http\Request;

class SmsCodeController
{
    public function __construct(
        private SmsCodeConfigRepository $smsCodeRepository
    ) {
    }

    public function screen(Request $request)
    {
        $smsCodes = $this->smsCodeRepository
            ->withCount(['smsCodes', 'tasks'])
            ->latest()
            ->get()
        ;
        $targetEvents = SmsCodeTargetEvent::cases();

        return WebResponse::viewRender(
            'modules.core.notify.sms-code-config._index',
            compact('smsCodes', 'targetEvents')
        );
    }
}
