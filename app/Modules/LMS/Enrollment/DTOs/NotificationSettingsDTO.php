<?php

namespace App\Modules\LMS\Enrollment\DTOs;

use App\Core\Platform\DTOs\BaseCustomServiceDTO;

class NotificationSettingsDTO extends BaseCustomServiceDTO
{
    public function getConfig(string $notificationType): self
    {
        $configData = $this->data[$notificationType] ?? [];
        return new self($configData);
    }

    public function getTitle(): string
    {
        return $this->data['notification']['title'] ?? '';
    }


    public function isSendSms(): bool
    {
        return !empty($this->data['condition_data']['is_send_sms']);
    }

    public function isSendEmail(): bool
    {
        return !empty($this->data['condition_data']['is_send_email']);
    }

    public function getSmsContent(): string
    {
        return $this->data['notification']['content_sms'] ?? '';
    }

    public function getEmailTitle(): string
    {
        return $this->data['notification']['mail_title'] ?? '';
    }

    public function getEmailContent(): string
    {
        return $this->data['notification']['content_mail'] ?? '';
    }

    public function getCustomVariableKeys(): array
    {
        return $this->data['customVariableKeys'] ?? [];
    }

    public function getNotificationKeys(): array
    {
        return array_keys($this->all());
    }
}
