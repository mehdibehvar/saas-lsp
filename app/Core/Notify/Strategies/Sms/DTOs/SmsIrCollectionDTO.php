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

namespace App\Core\Notify\Strategies\Sms\DTOs;

use Illuminate\Support\Collection;

class SmsIrCollectionDTO extends Collection
{
    /**
     * Create a new collection.
     */
    public static function fromArray(array $data): self
    {
        $items = array_map(static function ($item) {
            return new static([
                'message'  => $item->MessageText      ?? '',
                'sender'   => (string) $item->Mobile   ?? '',
                'receptor' => (string) $item->Number ?? '',
                'date'     => $item->ReceivedDateTime    ?? '',
            ]);
        }, $data);

        return new static($items);
    }
}
