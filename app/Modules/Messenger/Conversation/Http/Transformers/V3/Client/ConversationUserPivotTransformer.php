<?php

namespace App\Modules\Messenger\Conversation\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Messenger\Conversation\Entities\ConversationUserPivot;

class ConversationUserPivotTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'status',
	];*/


}
