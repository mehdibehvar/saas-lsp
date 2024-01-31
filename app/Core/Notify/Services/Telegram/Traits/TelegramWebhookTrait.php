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

namespace App\Core\Notify\Services\Telegram\Traits;

use Illuminate\Support\Str;

trait TelegramWebhookTrait
{
    protected function isReplyToMessage(): bool
    {
        return \array_key_exists('reply_to_message', $this->webhookRequest['message']);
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

    protected function getStandardPhoneNumber(): ?string
    {
        if (!$this->isContactObjectExist()) {
            return null;
        }

        $mobile = $this->getMobile();
        if (Str::startsWith($mobile, '+98')) {
            $mobile = str_replace('+98', '0', $mobile);
        }

        if (Str::startsWith($mobile, '98')) {
            $mobile = str_replace('98', '0', $mobile);
        }

        return $mobile;
    }

    protected function getMessageText(): ?string
    {
        return $this->webhookRequest['message']['text'] ?? null;
    }

    private function isContactObjectExist(): bool
    {
        return \array_key_exists('contact', $this->webhookRequest['message']);
    }

    private function getMobile(): ?string
    {
        if (!$this->isContactObjectExist()) {
            return null;
        }

        return $this->webhookRequest['message']['contact']['phone_number'];
    }
}
