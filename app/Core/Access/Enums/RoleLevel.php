<?php

namespace App\Core\Access\Enums;

enum RoleLevel: int
{
    case Manager = 50;
    case Supervisor = 40;
    case Editor = 30;
    case Author = 20;
    case Reader = 10;

    public static function getRoleLevelByPermissions($permissions)
    {
        $manager = self::getManagerPermissions();
        $supervisor = self::getSupervisorPermissions();
        $editor = self::getEditorPermissions();
        $author = self::getAuthorPermissions();
        $reader = self::getReaderPermissions();

        if ($permissions == $manager) {
            return self::Manager;
        }
        if ($permissions == $supervisor) {
            return self::Supervisor;
        }
        if ($permissions == $editor) {
            return self::Editor;
        }
        if ($permissions == $author) {
            return self::Author;
        }
        if ($permissions == $reader) {
            return self::Reader;
        }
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
}
