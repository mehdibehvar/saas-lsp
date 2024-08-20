<?php

namespace App\Core\Attachment\Entities;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Media\Entities\MediaLibrary;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasOne;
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
//    protected $guarded = [];
    protected $fillable = ['attachment_id', 'entity_id', 'entity_type', 'transfer_status'];
//    protected $primaryKey = 'attachment_id';

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function attachment(): HasOne
    {
        return $this->hasOne(Attachment::class, 'id', 'attachment_id');
    }

    public function media(): HasOne
    {
        return $this->hasOne(MediaLibrary::class, 'id', 'media_id');
    }
}
