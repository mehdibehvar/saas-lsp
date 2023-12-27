<?php

namespace App\Core\Platform\EntitiesMap\Entities\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Platform\EntitiesMap\Entities\Entities\EntitiesMap;

class EntitiesMapTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'table_name',
		'namespace',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'table_name',
		'namespace',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'table_name',
		'namespace',
	];*/


}
