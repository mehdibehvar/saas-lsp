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

namespace App\Core\Notify\DTOs;

use Illuminate\Contracts\Support\Arrayable;

class RejectFor implements Arrayable
{
    public function __construct(
        public ?array $batches = [],
        public ?array $userIds = [],
    ) {
    }

    public function toArray()
    {
        return [
            'batches' => $this->batches,
            'user_ids' => $this->userIds,
        ];
    }
}
