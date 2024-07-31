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

use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\FieldsConfig;
use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Support\Facades\Auth;

class UniqueKeyUniqueRule implements InvokableRule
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
        $duplQ = User::query()
            ->where(static function ($q) use ($value) {
                return $q->orWhere('mobile', $value)
                    ->orWhere('email', $value)
                    ->orWhere('username', $value)
                    ->orWhere('national_code', $value)
                ;
            })
        ;

        if (Auth::check()) {
            $duplQ = $duplQ->where('id', '!=', Auth::user()->id);
        }

        $dupl = $duplQ->exists();
        if ($dupl) {
            $configs = app(FieldsConfig::class);
            $key     = $configs->getFieldConfig($attribute)->label ?? ':attribute';

            $fail("{$key} تکراری است و قبلا توسط کاربر دیگری استفاده شده است. اگر متعلق به خود شماست با آن وارد شوید.");
            // TODO: fix translation of validation error in modules
            // $fail(__('The :attribute must be unique.'));
        }
    }
}
