<?php

namespace App\Modules\Organization\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Organization\Entities\Organization;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;

class OrganizationTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'owner',
		'parent',
		'resources',
		'users',
        'media'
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

        return $this->item($owner, new SafeUserTransformer($this->request), 'owner');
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

        return $this->collection($users, new SafeUserTransformer($this->request), 'users');
    }

    public function includeMedia(Organization $organization): Collection
    {
        $media = $organization->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}
