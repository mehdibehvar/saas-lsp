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

namespace App\Core\BPMS\Enums;

enum ManualBulkAction: int
{
    case ExportExcel     = 1;
    case DeleteTask      = 2;
    case ChangeStateTask = 3;
    case ChangeOwnerTask = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::ExportExcel     => 'خروجی',
            self::DeleteTask      => 'حذف',
            self::ChangeStateTask => 'تغییر مرحله',
            self::ChangeOwnerTask => 'انتقال به فرد',
        };
    }

    public static function fromName(string $name): self
    {
        foreach (self::cases() as $case) {
            if ($name === $case->name) {
                return $case;
            }
        }

        throw new \ValueError("{$name} is not a valid backing value for enum " . self::class);
    }

    public function getStrategy(): string
    {
        return str($this->name)
            ->prepend('App\Core\BPMS\Services\ManualBulkAction\Strategies\\')
            ->value()
        ;
    }
}
