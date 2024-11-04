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

namespace App\Core\User\Validators\Authentication;

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;

class VerifyVerificationCodeValidator extends EntityValidator
{
    public function rules(): array
    {
        $recaptchaStatus = setting('google_recaptcha_v3_status');

        return [
            'input'                => 'required',
            'otp'                  => 'required',
            'g-recaptcha-response' => [
                $recaptchaStatus ? 'required' : 'sometimes',
                $recaptchaStatus ? 'captcha' : null,
            ],
        ];
    }

    public function hasCustomError(): bool
    {
        $input  = $this->get('input');
        $mobile = StringUtility::transformMobile($input);
        if (!is_valid_email($input) && !is_valid_mobile($mobile)) {
            $this->setError('شماره موبایل یا ایمیل وارد شده معتبر نمی باشد.');

            return true;
        }

        if (!User::findByMobile($mobile) && !User::findByEmail($input)) {
            $this->setError('شما در سایت عضو نیستید ابتدا در سایت عضو شوید.');

            return true;
        }

        return false;
    }

    public function attributes(): array
    {
        return [
            'input' => auth_label(),
        ];
    }
}
