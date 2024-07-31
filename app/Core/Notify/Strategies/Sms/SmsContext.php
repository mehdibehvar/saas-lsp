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

class SmsContext
{
    public function __construct(
        private readonly SmsStrategy $strategy
    ) {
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

    public function latestReceived(?int $count = null): array
    {
        return $this->strategy->latestReceived($count ?? config('notification.default_unseen_count'));
    }
}
