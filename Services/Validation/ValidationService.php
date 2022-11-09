<?php

namespace Services\Validation;

use Illuminate\Support\Facades\Validator;

class ValidationService
{
    public static function validate(array $data, $rules)
    {
        return Validator::make($data, $rules);
    }
}
