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

namespace App\Core\BPMS\Services\DistributionTask\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class DispatchException extends BusinessException
{
    public static function planDoesNotExists(): self
    {
        return new self(
            trans('bpms::dispatcher.distribution_plan_not_exists')
        );
    }

    public static function availableDateRangeNotFound(): self
    {
        return new self(
            'Available date range not found!'
        );
    }
}
