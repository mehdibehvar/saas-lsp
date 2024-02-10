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

namespace App\Core\Authentication\NotificationTemplates;

use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notification\Contracts\SMSTemplateInterface;

class SmsOTPTemplate extends BaseNotificationTemplate implements SMSTemplateInterface
{
    protected const TEMPLATE_NAME = 'OTPTemplate';

    protected null|string $templateIdentifier = null;

    protected array $messages = [];

    public function __construct(
        private readonly string  $token,
        private readonly ?string $appSignature
    ) {
        $this->templateIdentifier = config('services.sms.pattern');
    }

    public function getVars(): array
    {
        return [
            'token'        => $this->token,
            'appSignature' => $this->appSignature,
        ];
    }

    public function type(): NotificationTemplateType
    {
        return NotificationTemplateType::ONLINE;
    }

    public function getTemplate(): string
    {
        return '{{message}}';
    }
}
