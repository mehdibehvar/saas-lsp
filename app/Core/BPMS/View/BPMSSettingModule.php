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

namespace App\Core\BPMS\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\Enums\SmsCodeTargetEvent;
use App\Core\Notify\Repositories\SmsCodeConfigRepository;
use App\Core\Platform\Contracts\ModuleSettings;

class BPMSSettingModule implements ModuleSettings
{
    public function __construct(
        private SmsCodeConfigRepository $smsCodeRepository
    ) {
    }

    public function tabs(): array
    {
        return [
            [
                'title' => 'کدهای پیامکی',
                'tab'   => 'sms-code',
            ],
        ];
    }

    public function content(): string
    {
        $module   = 'bpms';
        $smsCodes = $this->smsCodeRepository
            ->withCount(['smsCodes', 'tasks'])
            ->latest()
            ->get()
        ;
        $targetEvents = SmsCodeTargetEvent::cases();

        return WebResponse::viewRender(
            'modules.bpms.sms-code-setting._index',
            compact('smsCodes', 'module', 'targetEvents')
        );
    }
}
