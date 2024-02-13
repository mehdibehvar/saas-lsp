<?php

namespace App\Modules\Portfolio\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class PortfolioApplicationException extends BusinessException
{
    private const PORTFOLIO_NOT_FOUND = 'پروژه پیدا نشد';

    public static function portfolioNotFound(): self
    {
        return new self(self::PORTFOLIO_NOT_FOUND);
    }
}
