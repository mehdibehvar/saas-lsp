<?php

namespace App\Modules\Support\Services\Notifier;

class NotificationOptions
{
    public array $options;

    public function __construct(string $keyOption)
    {
        $all = json_decode(setting('support_notifications', "[]"), true);
        $this->options = $all[$keyOption] ?? [];
    }

    public function all(): array
    {
        return $this->options;
    }

    public function exists(): bool
    {
        return !empty($this->options) &&
            (!empty($this->options['sms']) || !empty($this->options['email']));
    }

    public function empty($key): bool
    {
        return empty($this->options[$key]);
    }

    public function get(string $key, $default = null): mixed
    {
        return $this->options[$key] ?? $default;
    }

    /**
     * Notification delay in minutes
     */
    public function getNotificationDelay(): int
    {
        return config('support.notification_delay');
    }

    public function channels(): array
    {
        $channels = [];
        if (!$this->empty('sms')) {
            $channels[] = 'sms';
        }

        if (!$this->empty('email')) {
            $channels[] = 'email';
        }

        return $channels;
    }
}
