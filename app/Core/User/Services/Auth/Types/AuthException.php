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

namespace App\Core\User\Services\Auth\Types;

use App\Core\General\Contracts\Exceptions\BusinessException;

class AuthException extends BusinessException
{
    public static function invalidAuthType(): self
    {
        return new self('Invalid auth type!');
    }

    public static function loginLimitExceeded(int $loginLimitationCount): self
    {
        return new self(
            trans(
                'user::error-messages.login_limit_exceeded',
                compact('loginLimitationCount')
            )
        );
    }
}
