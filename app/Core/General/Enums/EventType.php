<?php

namespace App\Core\General\Enums;

enum EventType: string
{
    case CREATE = 'create';
    case UPDATE = 'update';
    case DELETE = 'delete';
}
