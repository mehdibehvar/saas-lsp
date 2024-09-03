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

namespace App\Core\User\Listeners;

use App\Core\Notify\Entities\ReceivedSms;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Services\SmsCode\Contracts\SmsCodeHandler;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\User\Entities\User;

class RegisterUserAfterReceivedSmsCode implements SmsCodeHandler
{
    public function __construct(
        private readonly NewSmsCodeReceived $event,
    ) {
    }

    public function handle(
        SmsCodeConfig $smsCodeConfig,
        ReceivedSms $receivedSms,
        ?User $sender,
    ): void {
        if (!$this->isNeeded($smsCodeConfig, $sender)) {
            return;
        }

        $user         = new User();
        $user->mobile = $receivedSms->sender;
        $user->verifyMobile();
        $user->save();
    }

    private function isNeeded(SmsCodeConfig $smsCodeConfig, ?User $sender): bool
    {
        return $smsCodeConfig->user_registration && null === $sender;
    }
}
