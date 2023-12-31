<?php

namespace App\Core\Platform\Quickbar\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\Platform\Icon\Http\Transformers\V3\Client\IconTransformer;

class QuickbarLinkTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'icon',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'icon_class',
		'url',
		'order',
		'is_active',
		'is_global',
		'is_custom_link',
		'is_external',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'icon_class',
		'url',
		'order',
		'is_active',
		'is_global',
		'is_custom_link',
		'is_external',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'icon_class',
		'url',
		'order',
		'is_active',
		'is_global',
		'is_custom_link',
		'is_external',
	];*/

    public function includeUser(QuickbarLink $quickbarLink): Item
    {
        $user = $quickbarLink->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeIcon(QuickbarLink $quickbarLink): Item
    {
        $icon = $quickbarLink->icon;

        return $this->item($icon, new IconTransformer($this->request), 'icon');
    }

}
