<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\CMS\Enums;

enum HookStatus: string
{
    case Draft     = 'draft';
    case Pending   = 'pending';
    case Published = 'published';
    case Archived  = 'archived';

    public function toPersian(): string
    {
        return match ($this) {
            HookStatus::Draft     => 'پیش نویس',
            HookStatus::Pending   => 'منتظر تایید',
            HookStatus::Published => 'منتشر شده',
            HookStatus::Archived  => 'آرشیو شده',
        };
    }

    public function color(): string
    {
        return match ($this) {
            HookStatus::Draft     => 'text-secondary-60',
            HookStatus::Pending   => 'text-primary',
            HookStatus::Published => 'text-success',
            HookStatus::Archived  => 'text-danger',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (HookStatus::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
