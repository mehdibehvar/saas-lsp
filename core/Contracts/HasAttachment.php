<?php

namespace Core\Contracts;

interface HasAttachment
{
    public function attachment_payload(): array;

    public function attachments();
}
