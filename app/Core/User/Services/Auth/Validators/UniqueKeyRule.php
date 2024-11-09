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

namespace App\Core\User\Services\Auth\Validators;

use App\Core\User\Services\Auth\FieldsConfig;
use App\Core\User\Services\Auth\Types\UniqueKey;
use Illuminate\Contracts\Validation\InvokableRule;

class UniqueKeyRule implements InvokableRule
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
        $uniqueKey = UniqueKey::normalizeUniqueKey($value);
        $validKeys = get_user_login_fields();

        if (!\in_array($uniqueKey->type->value, $validKeys, true)) {
            $configs = app(FieldsConfig::class);
            foreach ($validKeys as $key => $value) {
                $validKeys[$key] = $configs->getFieldConfig($value)->label ?? __($value);
            }

            $fail('شناسه ورود فقط می‌تواند ' . implode(' یا ', $validKeys) . ' باشد.');
            // TODO: fix translation of validation error in modules
            // $fail(__('The :attribute only can be') .' '. implode(' or ', $validKeys));
        }
    }
}
