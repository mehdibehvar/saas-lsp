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

class EventNotificationDTO
{
    public ?string $name = null;

    public function __construct(
        public int $creatorId,
        public int $eventId,
        public int $notificationId,
        public string $userIdColumn,
        public bool $isActive = false,
        public ?string $entityType = null,
        public ?string $entityId = null,
        public array $conditions = [],
        public array $payload = [],
    ) {
    }
}
