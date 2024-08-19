<?php

declare(strict_types=1);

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

namespace App\Core\Notify\Services\SmsCode;

use App\Core\Notify\Entities\ReceivedSms;
use App\Core\Notify\Repositories\ReceivedSmsRepository;
use App\Core\Notify\Repositories\SmsCodeConfigRepository;
use App\Core\Notify\Services\SmsCode\DTO\ReceivedSmsDTO;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use Illuminate\Contracts\Events\Dispatcher;

class ReceivedMessageHandler
{
    private bool $withoutUserResponse = false;

    public function __construct(
        private readonly SmsCodeConfigRepository $smsCodeRepository,
        private readonly ReceivedSmsRepository   $receivedSmsRepo,
        private readonly Dispatcher              $dispatcher,
    ) {
    }

    public function withoutUserResponse(): void
    {
        $this->withoutUserResponse = true;
    }

    public function handle(ReceivedSmsDTO $messageData): void
    {
        $config = $this->smsCodeRepository
            ->newQuery()
            ->where('code', '=', $this->normalizeCode($messageData->message))
            ->first()
        ;

        /** @var ReceivedSms $receivedCode */
        $receivedCode = $this->receivedSmsRepo
            ->firstOrCreate(
                array_merge(
                    [
                        'code_id' => $config?->id,
                        'provider' => config('services.sms.provider'),
                    ],
                    $messageData->toArray()
                )
            )
        ;

        // if config is null, it means that the received message is not valid.
        // if received code not was recently created, it means that this message has already been saved
        if (null === $config || ! $receivedCode->wasRecentlyCreated) {
            return;
        }

        $this->dispatcher
            ->dispatch(
                new NewSmsCodeReceived(
                    smsCodeConfigId    : $config->id,
                    receivedSmsId      : $receivedCode->id,
                    withoutUserResponse: $this->withoutUserResponse,
                )
            )
        ;
    }

    private function normalizeCode(string $code): ?string
    {
        return number_to_en(trim($code));
    }
}
