<?php

namespace App\Modules\CMS\Enums;

/**
 * Enum SeriesStatus
 *
 * This enum represents the different statuses a series can have in the CMS.
 * It includes methods to convert the enum values to Persian and to list all enum cases.
 */
enum SeriesStatus: string
{
    case Draft = 'draft';
    case inProgress = 'in_progress';
    case Completed = 'completed';
    case Archived = 'archived';

    /**
     * Convert the enum value to its Persian equivalent.
     *
     * @return string The Persian representation of the enum value.
     */
    public function toPersian(): string
    {
        return match ($this) {
            SeriesStatus::Draft => 'پیش نویس',
            SeriesStatus::inProgress => 'در جریان',
            SeriesStatus::Completed => 'تکمیل شده',
            SeriesStatus::Archived => 'آرشیو شده',
        };
    }

    /**
     * Get a list of all enum cases with their Persian equivalents.
     *
     * @return array An associative array where the keys are the enum values and the values are their Persian equivalents.
     */
    public static function list(): array
    {
        $list = [];
        foreach (SeriesStatus::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
