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

use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\User\Entities\TemporaryCode;
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\Exceptions\OTPException;
use App\Core\User\Services\OTPService\Templates\EmailOTPTemplate;
use App\Core\User\Services\OTPService\Templates\SmsOTPTemplate;

class OTPService
{
    const TEST_CODE = '123456';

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
        $inputs   = [
            $channel->value => $uniqueKey->value,
        ];
        $content = new NotificationContent(
            [$channel->value],
            'Verification code'
        );
        $content->setSubject('کد یکبار مصرف');
        $notifyData = new NotificationRecipientDto($content, $inputs);
        $notifyData->addTemplate($tempCode->channel, $template);

        AnonymousNotification::send($notifyData);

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

        throw new \RuntimeException('Channel is invalid!');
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
                    'code'       => $this->generateCode(),
                    'expires_at' => now()->addMinutes(2),
                ]
            )
        ;
    }

    private function generateCode(): string
    {
        if (app()->runningUnitTests()) {
            return self::TEST_CODE;
        }

        $codeLength = config('services.sms.verification_code_length');

        return implode(
            '',
            array_map(
                static fn () => random_int(0, 9),
                range(1, $codeLength)
            )
        );
    }
}
