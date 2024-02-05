<?php

namespace App\Modules\Portfolio\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Portfolio\Entities\Portfolio;

class PortfolioTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'status',
		'name',
		'start_date',
		'end_date',
		'url',
		'description',
		'thumbnail_uri',
		'video_uri',
		'progress_percent',
		'brand_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'status',
		'name',
		'start_date',
		'end_date',
		'url',
		'description',
		'thumbnail_uri',
		'video_uri',
		'progress_percent',
		'brand_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'status',
		'name',
		'start_date',
		'end_date',
		'url',
		'description',
		'thumbnail_uri',
		'video_uri',
		'progress_percent',
		'brand_id',
	];*/


}
