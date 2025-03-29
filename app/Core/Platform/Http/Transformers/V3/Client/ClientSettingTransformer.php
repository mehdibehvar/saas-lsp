<?php

namespace App\Core\Platform\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;

class ClientSettingTransformer extends BaseTransformer
{
//    protected array $availableIncludes = [];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'type',
		'slug',
		'name_en',
		'name_fa',
		'namespace',
		'is_active',
		'is_expanded',
		'created_at',
		'updated_at',
	];*/

//    protected array $hiddenFieldsInTransformOne = [
//		'id',
//		'created_at',
//		'updated_at',
//	];

    protected array $blackListFields = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
        'creator_id',
        'last_updater_id',
	];
}
