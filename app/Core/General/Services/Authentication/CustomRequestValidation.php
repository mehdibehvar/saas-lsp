<?php

namespace App\Core\General\Services\Authentication;

use Illuminate\Support\Facades\Validator;

class CustomRequestValidation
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
