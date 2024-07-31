<?php

namespace App\Core\Access\Enums;

enum RoleLevel: int
{
    case Manager = 50;
    case Supervisor = 40;
    case Editor = 30;
    case Author = 20;
    case Reader = 10;

    public static function getRoleLevelByPermissions($permissions): ?self
    {
        foreach (self::cases() as $case) {
            if (self::compareArrays($case->permissions(), $permissions)) {
                return $case;
            }
        }
        return null;
    }

    public function permissions(): array
    {
        return match ($this) {
            self::Manager => self::getManagerPermissions(),
            self::Supervisor => self::getSupervisorPermissions(),
            self::Editor => self::getEditorPermissions(),
            self::Author => self::getAuthorPermissions(),
            self::Reader => self::getReaderPermissions(),
        };
    }


    private static function getManagerPermissions(): array
    {
        return [
            PermissionType::Menu->value,
            PermissionType::Manage->value,
            PermissionType::Create->value,
            PermissionType::Read->value,
            PermissionType::Update->value,
            PermissionType::Delete->value,
            PermissionType::List->value,
            PermissionType::Publish->value
        ];
    }

    private static function getSupervisorPermissions(): array
    {
        return [
            PermissionType::Menu->value,
            PermissionType::Create->value,
            PermissionType::Read->value,
            PermissionType::Update->value,
            PermissionType::Delete->value,
            PermissionType::List->value,
            PermissionType::Publish->value
        ];
    }

    private static function getEditorPermissions(): array
    {
        return [
            PermissionType::Menu->value,
            PermissionType::Create->value,
            PermissionType::Read->value,
            PermissionType::Update->value,
            PermissionType::Delete->value,
            PermissionType::List->value,
        ];
    }

    private static function getAuthorPermissions(): array
    {
        return [
            PermissionType::Menu->value,
            PermissionType::Create->value,
            PermissionType::Read->value,
            PermissionType::Update->value,
            PermissionType::Delete->value,
            PermissionType::List->value
        ];
    }

    private static function getReaderPermissions(): array
    {
        return [
            PermissionType::Menu->value,
            PermissionType::Read->value,
            PermissionType::List->value,
        ];
    }

    private static function compareArrays(array $array1, array $array2): bool
    {
        sort($array1);
        sort($array2);

        return $array1 === $array2;
    }
}
