<?php

namespace App\Core\Notify\Strategies\Sms;

interface SmsStrategy
{
    public function send(string $phoneNumber, string $message):void;

    public function bulk(array $phoneNumbers, string $message):void;

    public function verify(string $phoneNumber, array $tokens):void;

    public function getCredit():int;

    public function latestUnseenReceived(int $count):array;

    public function latestReceived(int $count):array;
}
