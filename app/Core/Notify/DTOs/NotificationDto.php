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

use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\NotificationVisibility;
use App\Core\Notify\Services\Notifications\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notifications\Contracts\EmailTemplateAbstract;

class NotificationDto
{
    private string $title;

    private null|string $subject = null;

    private string $type;

    private array $users = [];

    public function __construct(
        private readonly BaseNotificationTemplate $template
    ) {
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function setSubject(string $subject): static
    {
        $this->subject = $subject;

        if ($this->template instanceof EmailTemplateAbstract) {
            $this->template->setMailSubject($subject);
        }

        return $this;
    }

    public function setUsers(array $users): static
    {
        $this->users = $users;

        return $this;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function getVisibility(): NotificationVisibility
    {
        return $this->isForAllUsers() ? NotificationVisibility::PUBLIC : NotificationVisibility::PRIVATE;
    }

    public function getUsers(): array
    {
        return $this->users;
    }

    public function getType(): NotificationType
    {
        return NotificationType::fromName(strtoupper($this->type));
    }

    public function getTemplate(): BaseNotificationTemplate
    {
        return $this->template;
    }

    public function isPrivate(): bool
    {
        return \count($this->users) >= 1;
    }

    public function isForAllUsers(): bool
    {
        return 0 === \count($this->users);
    }
}
