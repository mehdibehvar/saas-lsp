<?php

namespace App\Core\Attachment\Entities;

use App\Core\Attachment\Enums\AttachmentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $attachment_id
 * @property AttachmentType $entity_id
 * @property string $entity_type
 *
 * @property Model $entity
 */
class HasAttachment extends Model
{
    protected $table = 'core_entity_has_attachment';

    public $timestamps = false;
    protected $guarded = ['id'];

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }
}
