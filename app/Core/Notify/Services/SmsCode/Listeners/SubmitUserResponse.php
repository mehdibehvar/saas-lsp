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

namespace App\Core\Notify\Services\SmsCode\Listeners;

use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\ReceivedSms;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Repositories\ReceivedSmsRepository;
use App\Core\Notify\Repositories\SmsCodeConfigRepository;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SubmitUserResponse implements ShouldQueue
{
    public function __construct(
        private readonly SmsCodeConfigRepository $smsCodeRepository,
        private readonly ReceivedSmsRepository $receivedSmsRepo,
        private readonly UserRepository $userRepository,
    ) {
    }

    public function handle(NewSmsCodeReceived $event): void
    {
        if ($event->withoutUserResponse) {
            return;
        }

        /** @var SmsCodeConfig $smsCodeConfig */
        $smsCodeConfig = $this->smsCodeRepository
            ->newQuery()
            ->find($event->smsCodeConfigId)
        ;

        /** @var ReceivedSms $receivedSms */
        $receivedSms = $this->receivedSmsRepo
            ->newQuery()
            ->find($event->receivedSmsId)
        ;
        if (null === $smsCodeConfig || null === $receivedSms) {
            Log::error('Sms code config or received sms not found! in SubmitUserResponse');

            return;
        }

        /** @var User $user */
        $user = $this->userRepository
            ->newQuery()
            ->findByMobile($receivedSms->sender)
        ;

        if ($this->receivedSmsRepo->isReceivedSmsDuplicated($receivedSms)) {
            $this->send(
                $receivedSms->sender,
                'Duplicate SMS Code',
                setting('duplicate_reply_sms_code_text'),
                $user
            );

            return;
        }

        $this->send(
            $receivedSms->sender,
            'Check Sms Code Reply',
            $smsCodeConfig->reply_text,
            $user
        );
    }

    private function send(
        string $mobile,
        string $title,
        string $text,
        ?User $user
    ): void {
        $inputs = [
            NotificationChannel::SMS->value => $mobile,
        ];
        $variables = [
            '#user.full_name#' => static fn (User $user) => $user->full_name,
        ];
        $text = TextVariableInjector::inject(
            variables: $variables,
            model: $user,
            text: $text
        );

        $channels = [
            NotificationChannel::SMS->value,
        ];
        $content = (new NotificationContent($channels, $title))
            ->setSmsContent($text)
        ;
        $notifyData = (new NotificationRecipientDto($content, $inputs));
        AnonymousNotification::send($notifyData);
    }
}
