<?php

namespace App\Core\Access\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Access\Entities\Permission;

class PermissionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'name_en',
		'name_fa',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'name_en',
		'name_fa',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'name_en',
		'name_fa',
	];*/


}
