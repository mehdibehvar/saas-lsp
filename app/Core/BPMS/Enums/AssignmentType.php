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

enum AssignmentType: int
{
    case StateAllowedOwners           = 1;
    case WorkflowAllowedInitiators    = 2;
    case WorkflowOwnerCandidates      = 3;
    case WorkflowAuthorizedImporters  = 4;
    case WorkflowDistributionManagers = 5;

    public function toPersian(): string
    {
        return match ($this) {
            self::WorkflowAllowedInitiators    => 'ایجاد کنندگان مجاز',
            self::WorkflowOwnerCandidates      => 'دریافت کنندگان تسک',
            self::WorkflowAuthorizedImporters  => 'ایمپورت کنندگان تسک',
            self::WorkflowDistributionManagers => 'مسئولان توزیع',
            self::StateAllowedOwners           => 'افراد مجاز مراحل فرایند',
        };
    }
}
