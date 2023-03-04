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
            PlatformType::Module => 'ماژول',
            PlatformType::SubModule => 'ساب ماژول',
            PlatformType::Entity => 'موجودیت',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (PlatformType::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
