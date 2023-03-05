<?php

namespace App\Core\Access\Enums;

enum PermissionType: string
{
    case MenuAccess = 'menu access';
    case Manage = 'manage';
    case Create = 'Create';
    case Read = 'read';
    case Update = 'update';
    case Delete = 'delete';
    case List = 'list';
    case Publish = 'publish';
}
