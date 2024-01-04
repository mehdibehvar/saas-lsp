<?php

namespace App\Modules\CMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\CMS\Entities\HookDownload;

class HookDownloadTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];



    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'hook_id',
		'new_user',
		'count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'hook_id',
		'new_user',
		'count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'hook_id',
		'new_user',
		'count',
	];*/


}
