<?php

namespace App\Modules\LMS\Faculty\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class FacultyTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
	];

    protected array $defaultIncludes = [
        'user'
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'type',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'type',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'type',
		'status',
	];*/

    public function includeUser(Faculty $faculty): Item
    {
        $user = $faculty->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

}
