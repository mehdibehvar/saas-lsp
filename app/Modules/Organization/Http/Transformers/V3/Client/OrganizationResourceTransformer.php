<?php

namespace App\Modules\Organization\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Organization\Entities\OrganizationResource;
use App\Modules\Organization\Http\Transformers\V3\Client\OrganizationResourceTransformer;

class OrganizationResourceTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'organization_id',
		'entity_type',
		'entity_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'organization_id',
		'entity_type',
		'entity_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'organization_id',
		'entity_type',
		'entity_id',
	];*/

    public function includeEntity(OrganizationResource $organizationResource): Item
    {
        $entity = $organizationResource->entity;

        return $this->item($entity, new OrganizationResourceTransformer($this->request), 'entity');
    }

}
