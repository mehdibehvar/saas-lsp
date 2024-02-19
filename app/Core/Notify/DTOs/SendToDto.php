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

class SendToDto implements Arrayable
{
    public ?array $batches = [];
    public ?array $userIds = [];

    public function setBatches(?array $batches): self
    {
        $this->batches = $batches;
        return $this;
    }

    public function setUserIds(?array $userIds): self
    {
        $this->userIds = $userIds;
        return $this;
    }

    public function toArray()
    {
        return [
            'batches' => $this->batches,
            'user_ids' => $this->userIds,
        ];
    }
}
