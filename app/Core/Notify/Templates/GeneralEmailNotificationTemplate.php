<?php

namespace App\Core\Notify\Templates;

use App\Core\Notify\Contracts\EmailTemplateAbstract;
use App\Core\Notify\Enums\NotificationTemplateType;

class GeneralEmailNotificationTemplate extends EmailTemplateAbstract
{
    protected const TEMPLATE_NAME = 'generalEmailTemplate';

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

    public function parse(): string
    {
        $this->validate();

        $rawMessage = $this->messages[config('app.locale')];
        if (\array_key_exists($this->user->selected_language_key, $this->messages)) {
            $rawMessage = $this->messages[$this->user->selected_language_key];
        }

        return $rawMessage;
    }

    public function protectedParse(): string
    {
        $this->validate();
        $message = $this->messages[config('app.locale')];

        return str_replace('{{message}}', $message, $this->getTemplate());
    }
}
