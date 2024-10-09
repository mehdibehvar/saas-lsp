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

enum StateOrdinationType: int
{
    case AllowedOwners = 1;

    public function toPersian(): string
    {
        return match ($this) {
            self::AllowedOwners => 'افراد مجاز مراحل فرایند',
        };
    }
}
