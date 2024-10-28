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

enum WorkflowOrdinationType: int
{
    case AllowedInitiators        = 2;
    case OwnerCandidates          = 3;
    case AuthorizedImporters      = 4;
    case DistributionManagers     = 5;
    case DedicatedOwnerCandidates = 6;

    public function toPersian(): string
    {
        return match ($this) {
            self::AllowedInitiators        => 'ایجاد کنندگان مجاز',
            self::OwnerCandidates          => 'دریافت کنندگان تسک',
            self::AuthorizedImporters      => 'ایمپورت کنندگان تسک',
            self::DistributionManagers     => 'مسئولان توزیع',
            self::DedicatedOwnerCandidates => 'دریافت کنندگان اختصاصی تسک',
        };
    }
}
