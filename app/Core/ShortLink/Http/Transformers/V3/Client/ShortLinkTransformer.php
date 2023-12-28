<?php

namespace App\Core\ShortLink\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Http\Transformers\V3\Client\ShortLinkTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class ShortLinkTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
		'creator',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'provider_id',
		'slug',
		'url',
		'short_url',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'provider_id',
		'slug',
		'url',
		'short_url',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'provider_id',
		'slug',
		'url',
		'short_url',
	];*/

    public function includeEntity(ShortLink $shortLink): Item
    {
        $entity = $shortLink->entity;

        return $this->item($entity, new ShortLinkTransformer($this->request), 'entity');
    }
    public function includeCreator(ShortLink $shortLink): Item
    {
        $creator = $shortLink->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }

}
