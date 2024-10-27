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

namespace App\Core\BPMS\Services\OwnerOrdination;

use App\Core\BPMS\Services\OwnerOrdination\DTOs\DedicatedOwnerDTO;
use App\Core\BPMS\Services\OwnerOrdination\DTOs\DedicatedOwnersEntityDTO;
use App\Core\BPMS\Services\OwnerOrdination\Exceptions\OwnerOrdinationException;

class OwnerOrdinationValidation
{
    /**
     * @throws OwnerOrdinationException
     */
    public static function validateDedicatedOwners(array $dedicatedOwners): void
    {
        if (\count($dedicatedOwners) !== \count(
            array_filter($dedicatedOwners, static function ($element) {
                return $element instanceof DedicatedOwnerDTO;
            })
        )) {
            throw OwnerOrdinationException::invalidDedicatedOwnerData();
        }
    }

    /**
     * @param mixed $ownerEntities
     *
     * @throws OwnerOrdinationException
     */
    public static function validateDedicatedOwnerEntities($ownerEntities): void
    {
        if (\count($ownerEntities) !== \count(
            array_filter($ownerEntities, static function ($element) {
                return $element instanceof DedicatedOwnersEntityDTO;
            })
        )) {
            throw OwnerOrdinationException::invalidDedicatedOwnerEntityData();
        }
    }
}
