<?php

namespace App\Core\Notify\Strategies\Sms;

use Exception;

class SmsContext
{

    private SmsStrategy $strategy;

    public function __construct()
    {
        $provider = config('services.sms.provider');
        $this->strategy = $this->resolveStrategy($provider);
    }

    private function resolveStrategy(string $provider): SmsStrategy
    {
        return match ($provider) {
            'sms.ir' => new SmsIrStrategy(),
            'kavenegar' => new KavenegarStrategy(),
            default => throw new Exception('Strategy not found for this SMS provider.'),
        };
    }

    public function send(string $phoneNumber, string $message): self
    {
        $this->strategy->send($phoneNumber, $message);
        return $this;
    }

    public function bulk(array $phoneNumbers, string $message): self
    {
        $this->strategy->bulk($phoneNumbers, $message);
        return $this;
    }

    public function verify(string $phoneNumber, array $tokens): self
    {
        $this->strategy->verify($phoneNumber, $tokens);
        return $this;
    }

    public function getCredit(): int
    {
        return $this->strategy->getCredit();
    }

    public function latestUnseenReceived(?int $count = null): array
    {
        return $this->strategy->latestUnseenReceived($count ?? config('notification.default_unseen_count'));
    }
}
