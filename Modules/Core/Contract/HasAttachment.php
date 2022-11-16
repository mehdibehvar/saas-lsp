<?php

namespace Modules\Core\Contract;

interface HasAttachment
{
    public function attachment_payload(): array;

    public function attachments();
}
