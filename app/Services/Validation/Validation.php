<?php

namespace App\Services\Validation;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class Validation
{
    public function extendValidation(): void
    {
        Validator::extend('fullName', function ($attribute, $value, $parameters, $validator) {
            return str_contains(trim($value), ' ') && mb_strlen($value) > 6;
        });

        Validator::extend('mobile', function ($attribute, $value, $parameters, $validator) {
            return preg_match("/((\+98|0)?9\d{9})|((\+)?\d{10,12})/", $value);
        });
    }
}
