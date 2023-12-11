<?php

namespace App\Core\Notify\Traits;

use Illuminate\Support\Str;

trait TelegramWebhookTrait
{
    protected function isReplyToMessage(): bool
    {
        return array_key_exists('reply_to_message', $this->webhookRequest['message']);
    }

    protected function getUserFirstName(): ?string
    {
        return $this->webhookRequest['message']['from']['first_name'] ?? null;
    }

    protected function getUserLastName(): ?string
    {
        return $this->webhookRequest['message']['from']['last_name'] ?? null;
    }

    protected function getUsername(): ?string
    {
        return $this->webhookRequest['message']['from']['username'];
    }

    protected function getChatId(): int
    {
        return $this->webhookRequest['message']['chat']['id'];
    }

    protected function getReplyToMessage()
    {
        return $this->webhookRequest['message']['reply_to_message']['text'];
    }

    protected function getChatUserLocale()
    {
        return $this->webhookRequest['message']['from']['language_code'];
    }

    private function isContactObjectExist(): bool
    {
        return array_key_exists('contact', $this->webhookRequest['message']);
    }

    private function getMobile(): ?string
    {
        if (!$this->isContactObjectExist()) {
            return null;
        }

        return $this->webhookRequest['message']['contact']['phone_number'];
    }

    protected function getStandardPhoneNumber(): ?string
    {
        if (!$this->isContactObjectExist()) {
            return null;
        }

        $mobile = $this->getMobile();
        $startWithPlusNinetyEight = Str::startsWith($mobile, '+98');
        if ($startWithPlusNinetyEight) {
            $mobile = str_replace('+98', '0', $mobile);
        }

        $startWithNinetyEight = Str::startsWith($mobile, '98');
        if ($startWithNinetyEight) {
            $mobile = str_replace('98', '0', $mobile);
        }

        return $mobile;
    }

    protected function getMessageText(): ?string
    {
        return $this->webhookRequest['message']['text'] ?? null;
    }
}
