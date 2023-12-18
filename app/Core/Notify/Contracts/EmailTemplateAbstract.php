<?php

namespace App\Core\Notify\Contracts;

use Illuminate\Mail\Attachment;

abstract class EmailTemplateAbstract extends BaseNotificationTemplate
{
    protected string $mailSubject;

    protected array $attachments;

    public function getAttachments(): array
    {
        $convertedToAttachment = collect();
        foreach ($this->attachments as $attachment) {
            $convertedToAttachment->add(Attachment::fromPath($attachment));
        }

        return $convertedToAttachment->toArray();
    }

    public function setAttachments(array $storagePathAttachments): self
    {
        $this->attachments = $storagePathAttachments;

        return $this;
    }

    public function setMailSubject(string $subject): self
    {
        $this->mailSubject = $subject;

        return $this;
    }

    public function getMailSubject(): string
    {
        return $this->mailSubject;
    }
}
