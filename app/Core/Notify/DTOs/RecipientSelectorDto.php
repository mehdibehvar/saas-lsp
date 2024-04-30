<?php

declare(strict_types=1);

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

class RecipientSelectorDto implements Arrayable
{
    private ?array $batches = [];

    private ?array $userIds = [];

    private ?array $emails = [];

    private ?array $mobiles = [];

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

    public function getBatches(): array
    {
        return $this->batches ?? [];
    }

    public function getUserIds(): array
    {
        return $this->userIds ?? [];
    }

    public function getEmails(): array
    {
        return $this->emails ?? [];
    }

    public function setEmails(?array $emails): self
    {
        $this->emails = $emails;

        return $this;
    }

    public function getMobiles(): array
    {
        return $this->mobiles ?? [];
    }

    public function setMobiles(?array $mobiles): self
    {
        $this->mobiles = $mobiles;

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
