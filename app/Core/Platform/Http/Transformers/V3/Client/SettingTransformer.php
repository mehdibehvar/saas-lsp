<?php

namespace App\Core\Platform\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Platform\Entities\Setting;

class SettingTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'module',
		'type',
		'key',
		'hidden',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'module',
		'type',
		'key',
		'hidden',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'module',
		'type',
		'key',
		'hidden',
		'created_at',
		'updated_at',
	];*/


}
