<?php

namespace App\Modules\Marketing\PageEditor\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Marketing\PageEditor\Entities\PageMetaHistory;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class PageMetaHistoryTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'route_name',
		'meta_key',
		'meta_type',
		'meta_value',
		'created_by',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'route_name',
		'meta_key',
		'meta_type',
		'meta_value',
		'created_by',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'route_name',
		'meta_key',
		'meta_type',
		'meta_value',
		'created_by',
	];*/

    public function includeCreator(PageMetaHistory $pageMetaHistory): Item
    {
        $creator = $pageMetaHistory->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }

}
