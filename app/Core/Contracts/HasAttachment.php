<?php

namespace App\Core\Contracts;

interface HasAttachment
{
    public function attachmentPayload(): array;

    public function attachments();
}
