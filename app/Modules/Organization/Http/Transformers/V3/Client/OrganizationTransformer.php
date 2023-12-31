<?php

namespace App\Modules\Organization\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Organization\Entities\Organization;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\Organization\Http\Transformers\V3\Client\OrganizationTransformer;
use App\Modules\Organization\Http\Transformers\V3\Client\OrganizationResourceTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class OrganizationTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'owner',
		'parent',
		'resources',
		'users',
		'attachments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'owner_id',
		'max_discount_percent',
		'slug',
		'size',
		'type',
		'name_fa',
		'name_en',
		'description',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'owner_id',
		'max_discount_percent',
		'slug',
		'size',
		'type',
		'name_fa',
		'name_en',
		'description',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'owner_id',
		'max_discount_percent',
		'slug',
		'size',
		'type',
		'name_fa',
		'name_en',
		'description',
	];*/

    public function includeOwner(Organization $organization): Item
    {
        $owner = $organization->owner;

        return $this->item($owner, new UserTransformer($this->request), 'owner');
    }
    public function includeParent(Organization $organization): Item
    {
        $parent = $organization->parent;

        return $this->item($parent, new OrganizationTransformer($this->request), 'parent');
    }
    public function includeResources(Organization $organization): Collection
    {
        $resources = $organization->resources;

        return $this->collection($resources, new OrganizationResourceTransformer($this->request), 'resources');
    }
    public function includeUsers(Organization $organization): Collection
    {
        $users = $organization->users;

        return $this->collection($users, new UserTransformer($this->request), 'users');
    }
    public function includeAttachments(Organization $organization): Collection
    {
        $attachments = $organization->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}
