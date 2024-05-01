<?php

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
        $this->apiKey = config('services.sms.api_key');
        $this->senderNumber = config('services.sms.sender');
        $this->templateToken = config('services.sms.pattern');
        $this->api = new KavenegarApi($this->apiKey);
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

    public function latestUnseenReceived(int $count = 100): array
    {
        $data = $this->api->Receive($this->senderNumber, isread: 0);
        if (null === $data){
            return [];
        }
        return KavenegarCollectionDTO::collection($data);
    }
}
