<?php

namespace App\Core\User\Enums;

enum TemporaryCodeTypes: string
{
    case Mobile = 'mobile';
    case Email = 'email';
}
