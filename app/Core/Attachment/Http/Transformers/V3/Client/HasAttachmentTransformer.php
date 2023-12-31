<?php

namespace App\Core\Attachment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Http\Transformers\V3\Client\HasAttachmentTransformer;

class HasAttachmentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'attachment_id',
		'entity_id',
		'entity_type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'attachment_id',
		'entity_id',
		'entity_type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'attachment_id',
		'entity_id',
		'entity_type',
	];*/

    public function includeEntity(HasAttachment $hasAttachment): Item
    {
        $entity = $hasAttachment->entity;

        return $this->item($entity, new HasAttachmentTransformer($this->request), 'entity');
    }

}
