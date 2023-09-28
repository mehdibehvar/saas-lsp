<?php

namespace App\Core\Attachment\Traits;

use App\Core\Attachment\Entities\Attachment;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasAttachment
{
    public function attachments(): MorphToMany
    {
        return $this->morphToMany(Attachment::class, 'entity', 'core_entity_has_attachment');
    }

    public function hasAttachment(): bool
    {
        return (bool) $this->attachments->count();
    }

    public function attachmentPayload(): array
    {
        return [];
    }
}
