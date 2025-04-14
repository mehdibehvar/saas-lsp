<?php

namespace App\Modules\LMS\Product\Exceptions\Technical;

use App\Exceptions\TechnicalException;

class CertificationException extends TechnicalException
{
    private const ALL_PARAMETERS_SHOULD_NOT_BE_NULL = 'At least one parameter must be provided. For single certificate issuance, the enrollment ID must be specified. For bulk certificate issuance, either the product ID or the progress percentage must be provided to identify the relevant enrollments for the specified course.';

    public static function allParametersShouldNotBeNull(): self
    {
        return new self(self::ALL_PARAMETERS_SHOULD_NOT_BE_NULL);
    }
}