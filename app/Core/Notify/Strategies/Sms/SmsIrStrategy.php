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

namespace App\Core\Notify\Strategies\Sms;

use App\Core\Notify\Strategies\Sms\DTOs\SmsIrCollectionDTO;
use Cryptommer\Smsir\Classes\Smsir;

class SmsIrStrategy implements SmsStrategy
{
    private Smsir $api;
    private string $apiKey;
    private string $senderNumber;
    private string $templateToken;

    public function __construct()
    {
        $this->apiKey        = config('services.sms.api_key');
        $this->senderNumber  = config('services.sms.sender');
        $this->templateToken = config('services.sms.pattern');
        $this->api           = new Smsir($this->senderNumber, $this->apiKey);
    }

    public function send($phoneNumber, string $message): void
    {
        $this->api->Send()->Bulk($message, [$phoneNumber]);
    }

    public function bulk($phoneNumbers, $message): void
    {
        $this->api->Send()->Bulk($message, $phoneNumbers);
    }

    public function verify(string $phoneNumber, array $tokens): void
    {
        $tokens = collect($tokens)->map(static function ($key, $value) {
            return [
                'name'  => $value,
                'value' => $key,
            ];
        })->values()->toArray();

        $this->api->Send()->Verify($phoneNumber, $this->templateToken, $tokens);
    }

    public function getCredit(): int
    {
        return $this->api->Setting()->getCredit()?->Data;
    }

    public function latestUnseenReceived(int $count): array
    {
        $data = $this->api->Report()->LatestReceived($count)->Data;
        if (null === $data) {
            return [];
        }

        return SmsIrCollectionDTO::fromArray($data)->toArray();
    }

    public function latestReceived(int $count): array
    {
        $data = $this->api->Report()->TodayReceived($count)->Data;
        if (null === $data) {
            return [];
        }

        return SmsIrCollectionDTO::fromArray($data)->toArray();
    }
}
