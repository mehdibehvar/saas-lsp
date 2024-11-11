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

namespace App\Core\BPMS\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class InvalidOwnerException extends BusinessException
{
    public static function cannotChangeOwner(): self
    {
        return new self(
            trans('bpms::error-messages.cannot_change_follower')
        );
    }

    public static function invalidSelectedOwner(): self
    {
        return new self(
            trans('bpms::error-messages.invalid_selected_owner')
        );
    }
}
