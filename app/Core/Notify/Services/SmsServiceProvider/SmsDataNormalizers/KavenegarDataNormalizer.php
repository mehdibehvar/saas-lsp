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

namespace App\Core\Notify\Services\SmsServiceProvider\SmsDataNormalizers;

use App\Core\Notify\Services\SmsServiceProvider\Contracts\SmsDataNormalizer;
use App\Core\Notify\Services\SmsServiceProvider\DTOs\ReceivedSmsDTO;

class KavenegarDataNormalizer implements SmsDataNormalizer
{
    /**
     * @return array<ReceivedSmsDTO>
     */
    public function normalize(mixed $data, int $count): array
    {
        if (empty($data)) {
            return [];
        }

        $newData = array_map(
            callback: static function ($item) {
                return new ReceivedSmsDTO(
                    $item->message           ?? '',
                    (string) $item->sender   ?? '',
                    (string) $item->receptor ?? '',
                    $item->date              ?? ''
                );
            },
            array   : $data
        );

        return \array_slice($newData, 0, $count);
    }
}
