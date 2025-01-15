<?php

namespace App\Core\Notify\Http\Transformers\V3\Admin;

use App\Core\Notify\Entities\PredefinedMessage;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class PredefinedMessageTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
	];

    protected array $additionalFields = [
        'body',
    ];

    public function includeCreator(PredefinedMessage $predefinedMessage): Item
    {
        $creator = $predefinedMessage->creator;

        return $this->item(
            $creator,
            new UserTransformer($this->request),
            'creator'
        );
    }

    public function addBody(PredefinedMessage $predefinedMessage): string
    {
        return $predefinedMessage->body;
    }
}
