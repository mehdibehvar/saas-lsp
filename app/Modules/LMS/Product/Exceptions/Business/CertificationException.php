<?php

namespace App\Modules\LMS\Product\Exceptions\Business;


use App\Exceptions\BusinessException;

class CertificationException extends BusinessException
{
    private const ALREADY_BULK_ISSUANCE_CERTIFICATION = 'از بین %s مورد %s مدرک از قبل صادر شده است.';
    private const ALREADY_SINGLE_ISSUANCE_CERTIFICATION = 'این مدرک از قبل صادر شده است.';

    public static function alreadyBulkIssuanceCertification(int $total, int $count): self
    {
        return new self(sprintf(self::ALREADY_BULK_ISSUANCE_CERTIFICATION, $total, $count));
    }

    public static function alreadySingleIssuanceCertification(): self
    {
        return new self(self::ALREADY_SINGLE_ISSUANCE_CERTIFICATION);
    }
}
