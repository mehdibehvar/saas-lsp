<?php

namespace App\Core\Platform\Enums;

enum PlatformType: string
{
    case Module = 'module';
    case SubModule = 'sub_module';
    case Entity = 'entity';

    public function toPersian(): string
    {
        return match ($this) {
            self::Module => 'ماژول',
            self::SubModule => 'ساب ماژول',
            self::Entity => 'موجودیت',
        };
    }

    public function toClass(): string
    {
        return match ($this) {
            self::Module => 'primary-70',
            self::SubModule => 'success-70',
            self::Entity => 'warning-70',
        };
    }

    public function isEntity()
    {
        return $this == self::Entity;
    }

    public function isModule()
    {
        return $this == self::Module;
    }

    public static function list(): array
    {
        $list = [];
        foreach (self::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
