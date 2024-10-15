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
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\User\Entities\TemporaryCode;
use App\Core\User\Entities\User;
use App\Core\User\Services\OTPService\Exceptions\OTPException;
use App\Core\User\Services\OTPService\Templates\EmailOTPTemplate;
use App\Core\User\Services\OTPService\Templates\SmsOTPTemplate;

class OTPService
{
    public function check(string $input, string $code): bool
    {
        /** @var TemporaryCode $code */
        $code = TemporaryCode::query()
            ->where('channel', '=', $this->channelFromInput($input))
            ->where('value', '=', $input)
            ->where('code', '=', $code)
            ->where('expires_at', '>', now())
            ->first()
        ;

        if (null === $code) {
            return false;
        }
        // Expire code after use.
        $code->expires_at = now()->subSecond();
        $code->save();

        return true;
    }

    /**
     * @throws OTPException
     */
    public function validateOrFail(string $input, string $code): void
    {
        if ($this->check($input, $code)) {
            return;
        }

        throw OTPException::incorrect();
    }

    public function exists(string $input): bool
    {
        return TemporaryCode::query()
            ->where('channel', '=', $this->channelFromInput($input))
            ->where('value', '=', $input)
            ->where('expires_at', '>', now())
            ->exists()
        ;
    }

    public function send(
        string $input,
        ?User $user = null,
        ?string $signature = null
    ): void {
        $tempCode = $this->create($input, $user);
        $template = $this->getTemplate($tempCode, $signature);
        $inputs   = [
            $tempCode->channel->value => $input,
        ];
        $content = new NotificationContent(
            [$tempCode->channel->value],
            'Verification code'
        );
        $content->setSubject('کد یکبار مصرف');
        $notifyData = new NotificationRecipientDto($content, $inputs);
        $notifyData->addTemplate($tempCode->channel, $template);

        AnonymousNotification::send($notifyData);
    }

    public function channelFromInput(string $input): NotificationChannel
    {
        if (is_valid_mobile($input)) {
            return NotificationChannel::SMS;
        }

        if (is_valid_email($input)) {
            return NotificationChannel::EMAIL;
        }

        throw new \RuntimeException('Channel is invalid!');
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
        string $input,
        ?User $user = null,
    ): TemporaryCode {
        return TemporaryCode::query()
            ->updateOrCreate(
                [
                    'channel' => $this->channelFromInput($input),
                    'value'   => $input,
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
