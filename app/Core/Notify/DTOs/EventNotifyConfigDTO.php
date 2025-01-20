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

class EventNotifyConfigDTO
{
    public ?string $name = null;

    public ?string $entityType = null;

    public ?string $entityId = null;

    public bool $isActive = false;

    public array $conditions = [];

    public array $payload = [];

    public array $channels = [];

    public string $contentMail = '';

    public string $contentSms = '';

    public string $contentApp = '';

    public string $contentTelegram = '';

    public function __construct(
        public int $creatorId,
        public string $title,
        public int $eventId,
        public string $userIdColumn
    ) {
    }
}
