<?php

namespace App\Core\BPMS\Services\DistributionTask\Exceptions;

class DispatchException extends \RuntimeException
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

    public static function ownerNotFound(): self
    {
        return new self(

        );
    }
}
