<?php

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\User\Entities\UserRequest;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class UserRequestTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'responder',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'type',
		'user_id',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'type',
		'user_id',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'type',
		'user_id',
		'status',
	];*/

    public function includeUser(UserRequest $userRequest): Item
    {
        $user = $userRequest->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeResponder(UserRequest $userRequest): Item
    {
        $responder = $userRequest->responder;

        return $this->item($responder, new UserTransformer($this->request), 'responder');
    }

}
