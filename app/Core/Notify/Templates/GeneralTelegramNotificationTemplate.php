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

namespace App\Core\Notify\Templates;

use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Contracts\TelegramTemplateInterface;
use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Exceptions\MissingIdentifierOnlineTemplateException;

class GeneralTelegramNotificationTemplate extends BaseNotificationTemplate implements TelegramTemplateInterface
{
    protected const TEMPLATE_NAME = 'generalTextTemplate';

    protected const TEMPLATE_IDENTIFIER = null;

    protected array $messages = [];

    public function getVars(): array
    {
        return [
            'message' => $this->messages,
        ];
    }

    public function setMessages(array $messages): self
    {
        $this->messages = $messages;

        return $this;
    }

    public function type(): NotificationTemplateType
    {
        return NotificationTemplateType::LOCAL;
    }

    public function getTemplate(): string
    {
        return '{{message}}';
    }

    /**
     * @throws MissingIdentifierOnlineTemplateException
     */
    public function parse(): string
    {
        $this->validate();

        $message = $this->messages[config('app.locale')];
        if (\array_key_exists($this->user->selected_language_key, $this->messages)) {
            $message = $this->messages[$this->user->selected_language_key];
        }

        return str_replace('{{message}}', $message, $this->getTemplate());
    }

    /**
     * @throws MissingIdentifierOnlineTemplateException
     */
    public function protectedParse(): string
    {
        $this->validate();
        $message = $this->messages[config('app.locale')];

        return str_replace('{{message}}', $message, $this->getTemplate());
    }
}
