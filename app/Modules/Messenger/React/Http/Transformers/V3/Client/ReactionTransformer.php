<?php

namespace App\Modules\Messenger\React\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Messenger\React\Entities\Reaction;
use App\Modules\Messenger\React\Http\Transformers\V3\Client\ReactionTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class ReactionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'reactable',
		'reactBy',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'reactable_type',
		'reactable_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'reactable_type',
		'reactable_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'reactable_type',
		'reactable_id',
	];*/

    public function includeReactable(Reaction $reaction): Item
    {
        $reactable = $reaction->reactable;

        return $this->item($reactable, new ReactionTransformer($this->request), 'reactable');
    }
    public function includeReactBy(Reaction $reaction): Item
    {
        $reactBy = $reaction->reactBy;

        return $this->item($reactBy, new UserTransformer($this->request), 'reactBy');
    }

}
