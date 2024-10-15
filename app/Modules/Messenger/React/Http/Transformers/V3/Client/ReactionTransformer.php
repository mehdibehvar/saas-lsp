<?php

namespace App\Modules\Messenger\React\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;
use App\Modules\Messenger\React\Entities\Reaction;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;

class ReactionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'reactable',
		'reactBy',
	];

    public function includeReactable(Reaction $reaction): Item
    {
        $reactable = $reaction->reactable;

        return $this->item($reactable, new ReactionTransformer($this->request), 'reactable');
    }

    public function includeReactBy(Reaction $reaction): Item
    {
        $reactBy = $reaction->reactBy;

        return $this->item($reactBy, new SafeUserTransformer($this->request), 'reactBy');
    }

}
