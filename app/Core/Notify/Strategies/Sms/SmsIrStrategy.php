<?php

namespace App\Core\Notify\Strategies\Sms;

use App\Core\Notify\Strategies\Sms\DTOs\KavenegarCollectionDTO;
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
        $this->apiKey = config('services.sms.api_key');
        $this->senderNumber = config('services.sms.sender');
        $this->templateToken = config('services.sms.pattern');
        $this->api = new Smsir($this->senderNumber, $this->apiKey);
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
        $tokens = collect($tokens)->map(function ($key, $value) {
            return [
                'name' => $value,
                'value' => $key
            ];
        })->values()->toArray();

        $this->api->Send()->Verify($phoneNumber, $this->templateToken, $tokens);
    }

    public function getCredit(): int
    {
        return $this->api->Setting()->getCredit()?->Data;
    }

    public function latestUnseenReceived(int $count = 100): array
    {
        $data = $this->api->Report()->LatestReceived($count)->Data;
        if (null === $data){
            return [];
        }
        return SmsIrCollectionDTO::collection($data);
    }
}
