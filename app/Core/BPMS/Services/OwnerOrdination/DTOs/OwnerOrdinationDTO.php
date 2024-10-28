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

namespace App\Core\BPMS\Services\OwnerOrdination\DTOs;

use App\Core\BPMS\Services\OwnerOrdination\Exceptions\OwnerOrdinationException;
use App\Core\BPMS\Services\OwnerOrdination\OwnerOrdinationValidation;

class OwnerOrdinationDTO
{
    /**
     * @throws OwnerOrdinationException
     */
    public function __construct(
        public readonly array $dedicatedOwners,
        public readonly array $ownerEntities
    ) {
        OwnerOrdinationValidation::validateDedicatedOwners($this->dedicatedOwners);
        OwnerOrdinationValidation::validateDedicatedOwnerEntities($this->ownerEntities);
    }
}
