<?php

namespace App\Core\Platform\Icon\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Platform\Icon\Entities\Icon;

class IconTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'code',
		'class',
		'use_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'code',
		'class',
		'use_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'code',
		'class',
		'use_count',
	];*/


}
