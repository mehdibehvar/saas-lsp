<?php

namespace App\Exceptions;

class SortOrderException extends TechnicalException
{
    public const ADJUSTMENT_FAILED = 'Item reordering operation failed.';
    public const MISSING_SORT_ADJUSTMENT = 'Sorting information is not set. The withSortAdjustment method must be called before performing sorting operations.';

    public static function sortOrderError(): self
    {
        return new self(self::ADJUSTMENT_FAILED);
    }

    public static function missingSortAdjustment(): self
    {
        return new self(self::MISSING_SORT_ADJUSTMENT);
    }

    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_INTERNAL_SERVER_ERROR;
    }
}
