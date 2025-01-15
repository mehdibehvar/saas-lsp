<?php

use App\Core\Access\Enums\PermissionType;

return [
    'GET' => PermissionType::Read,
    'POST' => PermissionType::Create,
    'PUT' => PermissionType::Update,
    'PATCH' => PermissionType::Update,
    'DELETE' => PermissionType::Delete,
];
