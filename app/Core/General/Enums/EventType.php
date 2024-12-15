<?php

namespace App\Core\General\Enums;

enum EventType: string
{
    case CREATE = 'create';
    case RETRY = 'retry';
    case UPDATE = 'update';
    case DELETE = 'delete';
    case IMPORT = 'import';
}
