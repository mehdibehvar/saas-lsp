<?php

namespace App\Core\Notify\Strategies\Sms;

class SmsContext
{

    public function __construct(private readonly SmsStrategy $strategy)
    {
    }

    public function send(string $phoneNumber, string $message): void
    {
        $this->strategy->send($phoneNumber, $message);
    }

    public function bulk(array $phoneNumbers, string $message): void
    {
        $this->strategy->bulk($phoneNumbers, $message);
    }

    public function verify(string $phoneNumber, array $tokens): void
    {
        $this->strategy->verify($phoneNumber, $tokens);
    }

    public function getCredit(): int
    {
        return $this->strategy->getCredit();
    }

    public function latestUnseenReceived(int $count = 100): array
    {
        return $this->strategy->latestUnseenReceived($count);
    }
}
