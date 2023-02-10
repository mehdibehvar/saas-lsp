<?php

namespace App\Core\General\Utilities;

class Ip
{
    public function __construct(private string $ip)
    {
        if (!filter_var($ip, FILTER_VALIDATE_IP) !== false) {
            throw new \InvalidArgumentException("{$ip} is not a valid ip");
        }
    }

    public function __toString()
    {
        return $this->ip;
    }

    public static function fromString(string $ip): Ip
    {
        return new Ip($ip);
    }
}
