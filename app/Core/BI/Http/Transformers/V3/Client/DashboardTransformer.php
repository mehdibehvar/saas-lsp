<?php

namespace App\Core\BI\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Http\Transformers\V3\Client\WidgetTransformer;

class DashboardTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'widgets',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'slug',
		'name_fa',
		'name_en',
		'order',
		'is_active',
		'show_in_menu',
		'allowed_roles',
		'allowed_users',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'slug',
		'name_fa',
		'name_en',
		'order',
		'is_active',
		'show_in_menu',
		'allowed_roles',
		'allowed_users',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'slug',
		'name_fa',
		'name_en',
		'order',
		'is_active',
		'show_in_menu',
		'allowed_roles',
		'allowed_users',
	];*/

    public function includeWidgets(Dashboard $dashboard): Collection
    {
        $widgets = $dashboard->widgets;

        return $this->collection($widgets, new WidgetTransformer($this->request), 'widgets');
    }

}
