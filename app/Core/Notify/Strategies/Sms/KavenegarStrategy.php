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

use App\Core\Notify\Strategies\Sms\DTOs\KavenegarCollectionDTO;
use Kavenegar\KavenegarApi;

class KavenegarStrategy implements SmsStrategy
{
    private KavenegarApi $api;
    private string $apiKey;
    private string $senderNumber;
    private string $templateToken;

    public function __construct()
    {
        // TODO: read api key from config
        //$this->apiKey        = config('services.sms.api_key');
        $this->apiKey        = setting('_env_sms_api_key');
        $this->senderNumber  = config('services.sms.sender');
        $this->templateToken = config('services.sms.pattern');
        $this->api           = new KavenegarApi($this->apiKey);
    }

    public function send(string $phoneNumber, string $message): void
    {
        $this->api->Send($this->senderNumber, $phoneNumber, $message);
    }

    public function bulk(array $phoneNumbers, string $message): void
    {
        $this->api->SendArray($this->senderNumber, $phoneNumbers, $message);
    }

    public function verify(string $phoneNumber, array $tokens): void
    {
        $this->api->VerifyLookup(
            $phoneNumber,
            $tokens[0] ?? null,
            $tokens[1] ?? null,
            $tokens[2] ?? null,
            $this->templateToken
        );
    }

    public function getCredit(): int
    {
        return $this->api->AccountInfo()?->remaincredit;
    }

    public function latestUnseenReceived(int $count): array
    {
        $data = $this->api->Receive($this->senderNumber, isread: 0);
        if (null === $data) {
            return [];
        }

        return KavenegarCollectionDTO::fromArray($data)->take($count)->toArray();
    }

    public function latestReceived(int $count): array
    {
        $data = $this->api->Receive($this->senderNumber, isread: 1);
        if (null === $data) {
            return [];
        }

        return KavenegarCollectionDTO::fromArray($data)->take($count)->toArray();
    }
}
