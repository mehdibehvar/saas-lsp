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
use App\Core\Notify\Services\Notifications\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notifications\Contracts\EmailTemplateAbstract;

class AnonymousNotificationDto
{
    private null|string $subject = null;

    private NotificationType $type;

    public function __construct(
        private readonly BaseNotificationTemplate $template,
        private readonly string $input,
    ) {
    }

    public function setSubject(string $subject): static
    {
        $this->subject = $subject;

        if ($this->template instanceof EmailTemplateAbstract) {
            $this->template->setMailSubject($subject);
        }

        return $this;
    }

    public function setType(NotificationType $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getInput(): string
    {
        return $this->input;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function getType(): NotificationType
    {
        return $this->type;
    }

    public function getTemplate(): BaseNotificationTemplate
    {
        return $this->template;
    }
}
