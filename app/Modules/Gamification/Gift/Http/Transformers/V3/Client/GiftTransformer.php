<?php

namespace App\Modules\Gamification\Gift\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Gamification\Gift\Entities\Gift;
use App\Modules\Organization\Http\Transformers\V3\Client\OrganizationTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class GiftTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'organization',
		'creator',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'title',
		'price_value',
		'access_mode',
		'gift_type',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'title',
		'price_value',
		'access_mode',
		'gift_type',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'title',
		'price_value',
		'access_mode',
		'gift_type',
		'is_active',
	];*/

    public function includeOrganization(Gift $gift): Item
    {
        $organization = $gift->organization;

        return $this->item($organization, new OrganizationTransformer($this->request), 'organization');
    }
    public function includeCreator(Gift $gift): Item
    {
        $creator = $gift->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }

}
