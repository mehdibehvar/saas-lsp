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

namespace App\Core\BPMS\DTOs;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Carbon;

class DateRange implements Arrayable
{
    public const DATE_SEPARATOR = '-';

    public function __construct(
        public Carbon $start,
        public Carbon $end,
    ) {
    }

    public function toArray(): array
    {
        return [$this->start, $this->end];
    }

    public function toString(string $format = 'Y-m-d H:i:s'): string
    {
        return implode(self::DATE_SEPARATOR, [
            $this->start->format($format),
            $this->end->format($format),
        ]);
    }

    /**
     * construct name method.
     */
    public static function custom(string $start, string $end): self
    {
        return new self(
            Carbon::parse($start)->startOfDay(),
            Carbon::parse($end)->endOfDay()
        );
    }

    /**
     * construct name method.
     */
    public static function fromString(string $dateRange): self
    {
        list($start, $end) = explode(self::DATE_SEPARATOR, $dateRange);

        return self::custom($start, $end);
    }

    public static function today(): self
    {
        return new self(Carbon::now()->startOfDay(), Carbon::now()->endOfDay());
    }
}
