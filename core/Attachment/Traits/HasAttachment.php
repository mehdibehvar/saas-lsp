<?php

namespace Core\Attachment\Traits;

use Modules\Core\Entities\Attachment;

trait HasAttachment
{
    public function attachments()
    {
        return $this->morphToMany(Attachment::class, 'entity');
    }

    public function hasAttachment(): bool
    {
        return (bool) $this->attachments->count();
    }
}
