<?php

namespace App\Core\Media\Utilities;

class RandomStringGenerator
{
    private static ?RandomStringGenerator $instance = null;
    private string $randomString;

    private function __construct(int $length = 8)
    {
        $this->randomString = $this->generateRandomString($length);
    }

    public static function getInstance(int $length = 8): RandomStringGenerator
    {
        if (self::$instance === null) {
            self::$instance = new RandomStringGenerator($length);
        }
        return self::$instance;
    }

    private function generateRandomString(int $length = 8): string
    {
        return substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyz'), 0, $length);
    }

    public function getRandomString(): string
    {
        return $this->randomString;
    }
}
