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
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Utilities\NotificationVariables;
use Illuminate\Mail\Attachment;

abstract class EmailTemplateAbstract extends BaseNotificationTemplate
{
    protected string $mailSubject;

    protected array $attachments;

    protected EmailTheme $theme = EmailTheme::Default;

    public function setTheme(EmailTheme $theme): self
    {
        $this->theme = $theme;
        return $this;
    }

    public function setAttachments(array $attachmentPaths): self
    {
        $this->attachments = $attachmentPaths;

        return $this;
    }

    public function setMailSubject(string $subject): self
    {
        $this->mailSubject = $subject;

        return $this;
    }

    public function getAttachments(): array
    {
        $toAttachments = collect();
        foreach ($this->attachments as $attachment) {
            $toAttachments->add(Attachment::fromPath($attachment));
        }

        return $toAttachments->toArray();
    }

    public function getMailSubject(): string
    {
        return TextVariableInjector::inject(
            NotificationVariables::getAll(),
            $this->recipientData,
            $this->mailSubject
        );
    }

    public function getTheme(): EmailTheme
    {
        return $this->theme;
    }
}
