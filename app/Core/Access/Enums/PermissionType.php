<?php

namespace App\Core\Access\Enums;

enum PermissionType: string
{
    case Menu = 'menu';
    case Manage = 'manage';
    case Create = 'create';
    case Read = 'read';
    case Update = 'update';
    case Delete = 'delete';
    case List = 'list';
    case Publish = 'publish';
}
