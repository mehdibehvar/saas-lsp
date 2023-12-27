<?php

namespace App\Core\GalleryImage\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\GalleryImage\Http\Transformers\V3\Client\GalleryImageTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class GalleryImageTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
		'attachment',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'entity_type',
		'entity_id',
		'is_main',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'entity_type',
		'entity_id',
		'is_main',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'entity_type',
		'entity_id',
		'is_main',
	];*/

    public function includeEntity(GalleryImage $galleryImage): Item
    {
        $entity = $galleryImage->entity;

        return $this->item($entity, new GalleryImageTransformer($this->request), 'entity');
    }
    public function includeAttachment(GalleryImage $galleryImage): Item
    {
        $attachment = $galleryImage->attachment;

        return $this->item($attachment, new AttachmentTransformer($this->request), 'attachment');
    }

}
