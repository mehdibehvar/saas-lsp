<?php

namespace App\Core\Platform\Event\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;

class EventTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'module',
		'interface',
		'event',
		'name_en',
		'name_fa',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'module',
		'interface',
		'event',
		'name_en',
		'name_fa',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'module',
		'interface',
		'event',
		'name_en',
		'name_fa',
	];*/


}
