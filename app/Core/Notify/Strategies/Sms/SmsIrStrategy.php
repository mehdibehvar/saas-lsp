<?php

namespace App\Core\Notify\Strategies\Sms;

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

    public function send($phoneNumber, string $message):void
    {
        $this->api->Send()->Bulk($message, [$phoneNumber]);
    }

    public function bulk($phoneNumbers, $message):void
    {
        $this->api->Send()->Bulk($message, $phoneNumbers);
    }

    public function verify(string $phoneNumber, array $tokens):void
    {
        $this->api->Send()->Verify($phoneNumber, $this->templateToken, $tokens);
    }

    public function getCredit():int
    {
        $this->api->Setting()->getCredit();
    }

    public function latestUnseenReceived(int $count = 100):array
    {
        $this->api->Report()->LatestReceived($count);
    }
}
