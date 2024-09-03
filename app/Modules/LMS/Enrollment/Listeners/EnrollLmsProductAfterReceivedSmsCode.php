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

namespace App\Modules\LMS\Enrollment\Listeners;

use App\Core\Notify\Entities\ReceivedSms;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Enums\SmsCodeTargetEvent;
use App\Core\Notify\Services\SmsCode\Contracts\SmsCodeHandler;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;

class EnrollLmsProductAfterReceivedSmsCode implements SmsCodeHandler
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

        $enrollmentService = new EnrollmentService(
            $smsCodeConfig->entity,
            $sender,
            EnrollmentType::Product
        );
        $enrollmentService->setPayAmount(0)
            ->setDescription(
                sprintf(
                    'این کاربر با ارسال کد پیامکی %s در این دوره ثبت نام شد.',
                    $smsCodeConfig->code,
                )
            )
            ->save()
        ;
    }

    private function isNeeded(SmsCodeConfig $smsCodeConfig, ?User $sender): bool
    {
        return null !== $sender
            && SmsCodeTargetEvent::EnrollOnLmsProduct === $smsCodeConfig->target_event
            && !Enrollment::haveAlreadyEnrolled($smsCodeConfig->entity, $sender);
    }
}
