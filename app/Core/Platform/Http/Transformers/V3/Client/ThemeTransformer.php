<?php

namespace App\Core\Platform\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Platform\Entities\Theme;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class ThemeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'created_by',
		'mode',
		'name_en',
		'name_fa',
		'variables',
		'is_current',
		'version',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'created_by',
		'mode',
		'name_en',
		'name_fa',
		'variables',
		'is_current',
		'version',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'created_by',
		'mode',
		'name_en',
		'name_fa',
		'variables',
		'is_current',
		'version',
	];*/

    public function includeCreator(Theme $theme): Item
    {
        $creator = $theme->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }

}
