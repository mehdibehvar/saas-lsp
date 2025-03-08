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

namespace App\Core\User\Services\OTPService\Exceptions;

use App\Exceptions\BusinessException;

class OTPException extends BusinessException
{
    public static function incorrect(): self
    {
        return new self(trans('user::error-messages.invalid_otp_message'));
    }

    public static function invalidChannel(): self
    {
        return new static(
            trans('user::error-messages.invalid_channel_exception_message')
        );
    }

    public static function sendingCodeFailed(): self
    {
        return new self(
            trans('user::error-messages.sending_code_failed_exception_message')
        );
    }
}
