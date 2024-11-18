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

namespace App\Core\Notify\Services\SmsCode\Listeners\Handlers;

use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\ReceivedSms;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Repositories\ReceivedSmsRepository;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\Notify\Services\SmsCode\Contracts\SmsCodeHandler;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\User\Entities\User;

class SubmitUserResponseAfterReceivedSmsCode implements SmsCodeHandler
{
    public function __construct(
        private readonly ReceivedSmsRepository $receivedSmsRepo,
        private readonly NewSmsCodeReceived $event,
    ) {
    }

    public function handle(
        SmsCodeConfig $smsCodeConfig,
        ReceivedSms $receivedSms,
        ?User $sender,
    ): void {
        if ($this->event->withoutUserResponse) {
            return;
        }

        if ($this->receivedSmsRepo->isReceivedSmsDuplicated($receivedSms)) {
            $this->send(
                $receivedSms->sender,
                'Duplicate SMS Code',
                setting('duplicate_reply_sms_code_text'),
                $sender
            );

            return;
        }

        $this->send(
            $receivedSms->sender,
            'Check Sms Code Reply',
            $smsCodeConfig->reply_text,
            $sender
        );
    }

    public function getRecipientData(string $mobile, ?User $user): array
    {
        $data = compact('mobile');
        if (null === $user) {
            return $data;
        }

        return array_unique(
            array_merge(
                $user->toArray(),
                $data
            )
        );
    }

    private function send(
        string $mobile,
        string $title,
        string $text,
        ?User $user
    ): void {
        $variables = [
            '#user.full_name#' => static fn (User $user) => $user->full_name,
        ];
        $text = TextVariableInjector::inject(
            variables: $variables,
            model    : $user,
            text     : $text
        );

        $channels = [
            NotificationChannel::SMS->value,
        ];
        $content = (new NotificationContent($channels, $title))
            ->setSmsContent($text)
        ;
        $recipientData = $this->getRecipientData($mobile, $user);
        $notifyData    = new NotificationRecipientDto($content, $recipientData);
        AnonymousNotification::send($notifyData);
    }
}
