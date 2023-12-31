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

namespace App\Modules\Shop\Utility;

use Hekmatinasser\Verta\Verta;

class SentCalendarUtility
{
    public static function getFutureDays($days = 7)
    {
        $sentCalendar = [];
        for ($i = 1; $i <= $days; ++$i) {
            $date           = Verta::today()->addDays($i);
            $sentCalendar[] = [
                'date_fa'    => $date->format('Y-m-d'),
                'date_en'    => $date->formatGregorian('Y-m-d'),
                'date_human' => $date->format('l j F'),
                'day'        => $date->format('d'),
                'week'       => $date->format('l'),
                'timestamp'  => $date->timestamp,
                'hours'      => [
                    [
                        'title'  => '9 تا 12',
                        'status' => true,
                    ],
                    [
                        'title'  => '15 تا 18',
                        'status' => true,
                    ],
                    [
                        'title'  => '21 تا 23',
                        'status' => true,
                    ],
                ],
            ];
        }

        return $sentCalendar;
    }
}
