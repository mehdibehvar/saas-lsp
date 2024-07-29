<?php

namespace App\Core\GalleryImage\Http\Transformers\V3\Admin;

use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;

class GalleryImageTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'entity',
    ];

    protected array $defaultIncludes = [
        'attachment',
        'media'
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

    public function includeMedia(GalleryImage $galleryImage): Item
    {
        $media = $galleryImage->media;

        return $this->item($media, new MediaTransformer($this->request), 'media');
    }

}
