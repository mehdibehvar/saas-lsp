<?php

namespace App\Core\Persona\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Persona\Entities\Persona;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class PersonaTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'attachments',
        'media'
	];

    protected array $defaultIncludes = [
        'media'
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'name',
		'description',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'name',
		'description',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'name',
		'description',
		'is_active',
	];*/

    public function includeAttachments(Persona $persona): Collection
    {
        $attachments = $persona->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(Persona $persona): Collection
    {
        $media = $persona->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

}
