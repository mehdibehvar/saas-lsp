<?php

namespace App\Core\ActionLog\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\ActionLog\Entities\ActionLog;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\ActionLog\Http\Transformers\V3\Client\ActionLogTransformer;

class ActionLogTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'entity',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'entity_type',
		'entity_id',
		'action',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'entity_type',
		'entity_id',
		'action',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'entity_type',
		'entity_id',
		'action',
	];*/

    public function includeUser(ActionLog $actionLog): Item
    {
        $user = $actionLog->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeEntity(ActionLog $actionLog): Item
    {
        $entity = $actionLog->entity;

        return $this->item($entity, new ActionLogTransformer($this->request), 'entity');
    }

}
