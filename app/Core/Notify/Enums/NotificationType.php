<?php

namespace App\Core\Notify\Enums;

use App\Core\Notify\Exceptions\FromNameValueException;

enum NotificationType: int
{
    case INAPP = 0;

    case TELEGRAM = 1;

    case SMS = 2;

    case EMAIL = 3;

    /**
     * @throws FromNameValueException
     */
    public static function fromName(string $name): int
    {
        foreach (self::cases() as $status) {
            if ($name === $status->name) {
                return $status->value;
            }
        }

        throw new FromNameValueException("{$name} is not a valid backing value for enum " . self::class);
    }
}
