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

use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\ReceivedSms;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Repositories\ReceivedSmsRepository;
use App\Core\Notify\Repositories\SmsCodeConfigRepository;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\Notify\Services\SmsCode\Contracts\SmsCodeHandler;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SmsCodeReceivedHandler implements ShouldQueue
{
    private static array $handlers = [];

    public function __construct(
        private readonly SmsCodeConfigRepository $smsCodeRepository,
        private readonly ReceivedSmsRepository $receivedSmsRepo,
        private readonly UserRepository $userRepository,
    ) {
    }

    public static function addHandler(string $handlerClass, ?int $place = null): void
    {
        if (!is_subclass_of($handlerClass, SmsCodeHandler::class)) {
            throw new \InvalidArgumentException('The value passed is invalid');
        }
        $offset = $place ?? \count(self::$handlers);
        array_splice(self::$handlers, $offset, 0, $handlerClass);
    }

    public function handle(NewSmsCodeReceived $event): void
    {
        try {
            $smsCodeConfig = $this->getSmsCodeConfig($event);
            $receivedSms   = $this->getReceivedSms($event);
            $sender        = $this->findUserSender($receivedSms);
        } catch (\Exception $exception) {
            Log::error(
                $exception->getMessage(),
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            );

            return;
        }

        if (null === $smsCodeConfig->entity) {
            $this->handleSmsCodeWithoutProduct($receivedSms);

            return;
        }

        $this->runHandlers(
            $sender,
            $receivedSms,
            $event,
            $smsCodeConfig
        );
    }

    private function getSmsCodeConfig(NewSmsCodeReceived $event): SmsCodeConfig
    {
        $smsCodeConfig = $this->smsCodeRepository
            ->newQuery()
            ->find($event->smsCodeConfigId)
        ;

        if (null === $smsCodeConfig) {
            throw new \Exception('Sms code config not found');
        }

        return $smsCodeConfig;
    }

    private function getReceivedSms(NewSmsCodeReceived $event): ReceivedSms
    {
        $receivedSms = $this->receivedSmsRepo
            ->newQuery()
            ->find($event->receivedSmsId)
        ;

        if (null === $receivedSms) {
            throw new \Exception('Received sms not found!');
        }

        return $receivedSms;
    }

    private function findUserSender(ReceivedSms $receivedSms): ?User
    {
        return $this->userRepository
            ->newQuery()
            ->findByMobile($receivedSms->sender)
        ;
    }

    private function handleSmsCodeWithoutProduct(ReceivedSms $receivedSms): void
    {
        $inputs = [
            NotificationChannel::SMS->value => $receivedSms->sender,
        ];
        $channels = [
            NotificationChannel::SMS->value,
        ];
        $title   = 'The SMS code does not have an associated product';
        $message = 'کاربر گرامی در حال حاضر امکان ثبت نام در دوره مورد نظر وجود ندارد.';
        $content = (new NotificationContent($channels, $title))
            ->setSmsContent($message)
        ;
        $notifyData = (new NotificationRecipientDto($content, $inputs));
        AnonymousNotification::send($notifyData);
    }

    private function runHandlers(
        ?User $sender,
        ReceivedSms $receivedSms,
        NewSmsCodeReceived $event,
        SmsCodeConfig $smsCodeConfig
    ): void {
        foreach (self::$handlers as $key => $handlerClass) {
            if (!is_subclass_of($handlerClass, SmsCodeHandler::class)) {
                continue;
            }

            // after register user @see \App\Core\User\Listeners\RegisterUserAfterReceivedSmsCode
            if (1 === $key && null === $sender) {
                $sender = $this->findUserSender($receivedSms);
            }

            /** @var SmsCodeHandler $handler */
            $handler = resolve($handlerClass, [
                'event' => $event,
            ]);
            $handler->handle($smsCodeConfig, $receivedSms, $sender);
        }
    }
}
