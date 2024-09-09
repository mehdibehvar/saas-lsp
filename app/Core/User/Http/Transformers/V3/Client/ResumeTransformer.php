<?php

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\User\Entities\Resume;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;

class ResumeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'type',
	];*/

    public function includeUser(Resume $resume): Item
    {
        $user = $resume->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

}
