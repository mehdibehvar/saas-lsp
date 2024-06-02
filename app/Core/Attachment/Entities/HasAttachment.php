<?php

namespace App\Core\Attachment\Entities;

use App\Core\Attachment\Enums\AttachmentType;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $attachment_id
 * @property AttachmentType $entity_id
 * @property string $entity_type
 *
 * @property BaseModel $entity
 */
class HasAttachment extends BaseModel
{
    protected $table = 'core_entity_has_attachment';

    public $timestamps = false;
    protected $guarded = ['id'];

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'id', 'attachment_id');
    }
}
