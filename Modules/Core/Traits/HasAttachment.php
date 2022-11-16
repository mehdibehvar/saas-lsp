<?php

namespace Modules\Core\Traits;

use Modules\Core\Entities\Attachment\Attachment;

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
