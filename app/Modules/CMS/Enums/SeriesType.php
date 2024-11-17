<?php

namespace App\Modules\CMS\Enums;

/**
 * Enum SeriesType
 *
 * This enum represents the different types of series available in the CMS.
 * It includes methods to convert the enum values to Persian and to list all enum cases.
 */
enum SeriesType: string
{
    case General = 'general';
    case Podcast = 'podcast';
    case Book = 'book';

    /**
     * Convert the enum value to its Persian equivalent.
     *
     * @return string The Persian representation of the enum value.
     */
    public function toPersian(): string
    {
        return match ($this) {
            SeriesType::General => 'عمومی',
            SeriesType::Podcast => 'پادکست',
            SeriesType::Book => 'کتاب',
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
        foreach (SeriesType::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
