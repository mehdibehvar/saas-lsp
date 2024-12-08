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

namespace App\Modules\CMS\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;
use Illuminate\Contracts\Support\Arrayable;

/**
 * Enum SeriesStatus.
 *
 * This enum represents the different statuses a series can have in the CMS.
 * It includes methods to convert the enum values to Persian and to list all enum cases.
 */
enum SeriesStatus: string implements Arrayable
{
    use EnumHasPersianListTrait;

    case Draft      = 'draft';
    case inProgress = 'in_progress';
    case Completed  = 'completed';
    case Archived   = 'archived';

    /**
     * Convert the enum value to its Persian equivalent.
     *
     * @return string the Persian representation of the enum value
     */
    public function toPersian(): string
    {
        return match ($this) {
            SeriesStatus::Draft      => 'پیش نویس',
            SeriesStatus::inProgress => 'در جریان',
            SeriesStatus::Completed  => 'تکمیل شده',
            SeriesStatus::Archived   => 'آرشیو شده',
        };
    }

    /**
     * Get the instance as an array.
     *
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'label' => $this->toPersian(),
        ];
    }

    /**
     * Get a list of all enum cases with their Persian equivalents.
     *
     * @return array an associative array where the keys are the enum values and the values are their Persian equivalents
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
