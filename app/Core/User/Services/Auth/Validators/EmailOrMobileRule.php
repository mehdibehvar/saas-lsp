<?php

declare (strict_types = 1);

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

namespace App\Core\User\Services\Auth\Validators;

use App\Core\General\Utilities\StringUtility;
use Illuminate\Contracts\Validation\InvokableRule;

class EmailOrMobileRule implements InvokableRule
{
    /**
     * Run the validation rule.
     *
     * @param string   $attribute
     * @param mixed    $value
     * @param \Closure $fail
     */
    public function __invoke($attribute, $value, $fail): void
    {
        $mobile = StringUtility::transformMobile($value);
        if (
            !is_valid_email($value)
            &&
            !is_valid_mobile($mobile)
        ) {
            $fail('فقط می‌توانید ایمیل یا موبایل معتبر وارد کنید. مقدار وارد شده معتبر نیست!');
            // TODO: fix translation of validation error in modules
            // $fail(__('The :attribute only can be') .' '. implode(' or ', $validKeys));
        }
    }
}
