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

namespace App\Core\Notify\Contracts;

use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Exceptions\MissingIdentifierOnlineTemplateException;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\App;

abstract class BaseNotificationTemplate
{
    protected null|int $lastTryTimeInHour = null;

    protected null|int $maxTryCount = null;

    protected null|User $user = null;

    protected array $protectedVars = [];

    final public function getName(): string
    {
        return static::TEMPLATE_NAME;
    }

    final public function getIdentifier(): null|string
    {
        return static::TEMPLATE_IDENTIFIER;
    }

    abstract public function getVars(): array;

    abstract public function type(): NotificationTemplateType;

    abstract public function getTemplate(): string;

    abstract public function parse(): string;

    abstract public function protectedParse(): string;

    public function setUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    final public function getLastTryTimeInHour(): ?int
    {
        return (int) ($this->lastTryTimeInHour ?? config('Notification.last_try_time_in_hour'));
    }

    final public function getMaxTryCount(): ?int
    {
        return (int) ($this->maxTryCount ?? config('Notification.max_try_count'));
    }

    public function getLocale(): string
    {
        $local = App::getLocale();
        if (isset($this->user)) {
            $local = $this->user->selected_language_key;
        }

        return $local;
    }

    /**
     * @throws MissingIdentifierOnlineTemplateException
     */
    protected function validate(): void
    {
        if (NotificationTemplateType::LOCAL === $this->type() && null !== $this->getIdentifier()) {
            throw new MissingIdentifierOnlineTemplateException(
                ucfirst($this->type()->name) . ' template can not has Identifier.'
            );
        }
    }

    protected function getUser(): null|User
    {
        return $this->user;
    }
}
