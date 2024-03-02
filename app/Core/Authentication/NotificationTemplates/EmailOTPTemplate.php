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

use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Services\Notification\Contracts\EmailTemplateAbstract;

class EmailOTPTemplate extends EmailTemplateAbstract
{
    protected const TEMPLATE_NAME = 'OTPTemplate';

    protected null|string $templateIdentifier = null;

    protected string $mailSubject = 'کد یکبار مصرف';

    protected EmailTheme $theme = EmailTheme::Default;

    public function __construct(
        protected string $token
    ) {
    }

    public function getVars(): array
    {
        return [
            'token' => $this->token,
        ];
    }

    public function type(): NotificationTemplateType
    {
        return NotificationTemplateType::LOCAL;
    }

    public function getTemplate(): string
    {
        return sprintf(
            '%s: <span style="font-weight: bold;font-size:18px;font-family:Roboto !important">{{token}}</span>',
            'کدیکبار مصرف'
        );
    }
}
