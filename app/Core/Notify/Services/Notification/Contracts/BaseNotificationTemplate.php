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

namespace App\Core\Notify\Services\Notification\Contracts;

use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Services\Notification\Exceptions\MissingIdentifierOnlineTemplateException;
use App\Core\Notify\Utilities\NotificationVariables;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\App;

abstract class BaseNotificationTemplate
{
    protected ?int $lastTryTimeInHour = null;

    protected ?int $maxTryCount = null;

    protected ?User $user = null;

    protected array $recipientData = [];

    protected array $messages = [];

    protected array $protectedVars = [];

    public function addMessage(string $language, string $message): self
    {
        $this->messages[$language] = $message;

        return $this;
    }

    final public function getName(): string
    {
        return static::TEMPLATE_NAME;
    }

    final public function getIdentifier(): ?string
    {
        return $this->templateIdentifier;
    }

    abstract public function getVars(): array;

    abstract public function type(): NotificationTemplateType;

    abstract public function getTemplate(): string;

    public function getLanguageMessage(): ?string
    {
        if (empty($this->messages)) {
            return null;
        }
        $message = $this->messages[config('app.locale')];
        if ($this->user !== null && \array_key_exists($this->user->selected_language_key, $this->messages)) {
            $message = $this->messages[$this->user->selected_language_key];
        }

        return $message;
    }

    final public function getLastTryTimeInHour(): ?int
    {
        return (int) ($this->lastTryTimeInHour ?? config('notification.last_try_time_in_hour'));
    }

    final public function getMaxTryCount(): ?int
    {
        return (int) ($this->maxTryCount ?? config('notification.max_try_count'));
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
    public function parse(): string
    {
        $this->validate();
        $vars = $this->getVars();
        $message = $this->getLanguageMessage();
        if ($message !== null) {
            $vars['message'] = $message;
        }

        $templateMessage = $this->getTemplate();
        foreach ($vars as $key => $value) {
            $templateMessage = str_replace("{{{$key}}}", $value, $templateMessage);
        }

        return TextVariableInjector::inject(
            NotificationVariables::getAll(),
            $this->recipientData,
            $templateMessage
        );
    }

    /**
     * @throws MissingIdentifierOnlineTemplateException
     */
    public function protectedParse(): string
    {
        $this->validate();
        $templateMessage = $this->getTemplate();
        foreach ($this->getVars() as $key => $value) {
            $templateMessage = str_replace("{{{$key}}}", (string) $value, $templateMessage);
        }

        return TextVariableInjector::inject(
            NotificationVariables::getAll(),
            $this->recipientData,
            $templateMessage
        );
    }

    public function setRecipientData(array $recipientData): self
    {
        $this->recipientData = $recipientData;

        return $this;
    }

    /**
     * @throws MissingIdentifierOnlineTemplateException
     */
    protected function validate(): void
    {
        if ($this->type() === NotificationTemplateType::LOCAL && $this->getIdentifier() !== null) {
            throw new MissingIdentifierOnlineTemplateException(
                ucfirst($this->type()->name).' template can not has Identifier.'
            );
        }
    }
}
