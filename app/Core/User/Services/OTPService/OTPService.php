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

namespace App\Core\User\Services\OTPService;

use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Utilities\Recipient;
use App\Core\User\Contracts\OTPGenerator;
use App\Core\User\Entities\TemporaryCode;
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\Exceptions\OTPException;
use App\Core\User\Services\OTPService\Templates\EmailOTPTemplate;
use App\Core\User\Services\OTPService\Templates\SmsOTPTemplate;

class OTPService
{
    public function __construct(
        private readonly OTPGenerator $otpGenerator,
    ) {
    }

    public function check(UniqueKey $uniqueKey, string $code): bool
    {
        /** @var TemporaryCode $tempCode */
        $tempCode = TemporaryCode::query()
            ->where('channel', '=', $uniqueKey->type->getChannel())
            ->where('value', '=', $uniqueKey->value)
            ->where('code', '=', number_to_en($code))
            ->where('expires_at', '>', now())
            ->first()
        ;

        if (null === $tempCode) {
            return false;
        }
        // Expire code after use.
        $tempCode->expires_at = now()->subSecond();
        $tempCode->save();

        return true;
    }

    /**
     * @throws OTPException
     */
    public function validateOrFail(UniqueKey $uniqueKey, string $code): void
    {
        if ($this->check($uniqueKey, $code)) {
            return;
        }

        throw OTPException::incorrect();
    }

    public function exists(UniqueKey $uniqueKey): bool
    {
        return TemporaryCode::query()
            ->where('channel', '=', $uniqueKey->type->getChannel())
            ->where('value', '=', $uniqueKey->value)
            ->where('expires_at', '>', now())
            ->exists()
        ;
    }

    public function send(
        UniqueKey $uniqueKey,
        ?User $user = null,
        ?string $signature = null
    ): OTPResponse {
        $channel  = $uniqueKey->type->getChannel();
        $tempCode = $this->create($uniqueKey, $user);
        $template = $this->getTemplate($tempCode, $signature);
        $content  = new NotifyContent(
            [$channel->value],
            'Verification code'
        );
        $content->setSubject('کد یکبار مصرف');
        $notifyData = new NotificationRecipientDto($content, $this->getRecipientData($uniqueKey, $user));
        $notifyData->addTemplate($tempCode->channel, $template);

        // In development mode, skip actual SMS/Email sending
        if (! config('app.debug') || ! env('SKIP_OTP_SENDING', false)) {
            $hasBeenSent = AnonymousNotification::sendNow($notifyData);
            if (! $hasBeenSent) {
                throw OTPException::sendingCodeFailed();
            }
        }

        return new OTPResponse($uniqueKey->value, $channel);
    }

    private function getTemplate(
        TemporaryCode $tempCode,
        ?string $signature = null
    ): BaseNotificationTemplate {
        if ($tempCode->channel->isEmail()) {
            return new EmailOTPTemplate((string) $tempCode->code);
        }

        if ($tempCode->channel->isSms()) {
            return new SmsOTPTemplate((string) $tempCode->code, $signature);
        }

        throw OTPException::invalidChannel();
    }

    private function create(
        UniqueKey $uniqueKey,
        ?User $user = null,
    ): TemporaryCode {
        return TemporaryCode::query()
            ->updateOrCreate(
                [
                    'channel' => $uniqueKey->type->getChannel(),
                    'value'   => $uniqueKey->value,
                    'user_id' => $user->id ?? null,
                ],
                [
                    'code'       => $this->otpGenerator->generate(),
                    'expires_at' => now()->addMinutes(2),
                ]
            )
        ;
    }

    private function getRecipientData(UniqueKey $uniqueKey, ?User $user): array
    {
        $data = [
            $uniqueKey->type->value => $uniqueKey->value,
        ];

        if (null === $user) {
            return $data;
        }

        return array_unique(
            array_merge(
                $data,
                Recipient::getRecipientDataFromUser($user)
            )
        );
    }
}
