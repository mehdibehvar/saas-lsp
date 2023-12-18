<?php

namespace App\Core\Notify\Contracts;

use Illuminate\Support\Facades\App;
use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Exceptions\MissingIdentifierOnlineTemplateException;
use App\Core\User\Entities\User;

abstract class BaseNotificationTemplate
{
    protected int|null $lastTryTimeInHour = null;

    protected int|null $maxTryCount = null;

    protected User|null $user = null;

    protected array $protectedVars = [];

    final public function getName(): string
    {
        return static::TEMPLATE_NAME;
    }

    final public function getIdentifier(): string|null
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
        return (int)($this->lastTryTimeInHour ?? config('Notification.last_try_time_in_hour'));
    }

    final public function getMaxTryCount(): ?int
    {
        return (int)($this->maxTryCount ?? config('Notification.max_try_count'));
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

    protected function getUser(): User|null
    {
        return $this->user;
    }

    public function getLocale(): string
    {
        $local = App::getLocale();
        if (isset($this->user)) {
            $local = $this->user->selected_language_key;
        }

        return $local;
    }
}
