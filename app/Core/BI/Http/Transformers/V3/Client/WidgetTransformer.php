<?php

namespace App\Core\BI\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\BI\Entities\Widget;
use App\Core\BI\Http\Transformers\V3\Client\DashboardTransformer;

class WidgetTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'dashboards',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'slug',
		'title',
		'required_modules',
		'order',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'slug',
		'title',
		'required_modules',
		'order',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'slug',
		'title',
		'required_modules',
		'order',
		'is_active',
	];*/

    public function includeDashboards(Widget $widget): Collection
    {
        $dashboards = $widget->dashboards;

        return $this->collection($dashboards, new DashboardTransformer($this->request), 'dashboards');
    }

}
