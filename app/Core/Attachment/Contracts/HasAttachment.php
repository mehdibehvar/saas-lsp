<?php

namespace App\Core\Attachment\Contracts;

interface HasAttachment
{
    public function attachmentPayload(): array;

    public function attachments();
}
