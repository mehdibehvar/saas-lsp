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

namespace App\Core\Notify\Services\SmsCode\DTO;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Carbon;

class ReceivedSmsDTO implements Arrayable
{
    public Carbon $receivedAt;

    public function __construct(
        public string $message,
        public string $sender,
        int $date,
        public ?string $receptor = null,
    ) {
        $this->receivedAt = Carbon::createFromTimestamp($date);
    }

    public function toArray(): array
    {
        return [
            'message'     => $this->message,
            'sender'      => $this->sender,
            'received_at' => $this->receivedAt,
            'receptor'    => $this->receptor ?? '',
        ];
    }
}
