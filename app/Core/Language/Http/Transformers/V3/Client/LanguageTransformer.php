<?php

namespace App\Core\Language\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Language\Entities\Language;

class LanguageTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'key',
		'name',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'key',
		'name',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'key',
		'name',
		'status',
	];*/


}
