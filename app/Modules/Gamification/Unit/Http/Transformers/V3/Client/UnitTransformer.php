<?php

namespace App\Modules\Gamification\Unit\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Http\Transformers\V3\Client\UserUnitTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class UnitTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'userUnits',
		'attachments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'type',
		'name_en',
		'name_fa',
		'price',
		'is_buyable',
		'is_cashable',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'type',
		'name_en',
		'name_fa',
		'price',
		'is_buyable',
		'is_cashable',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'type',
		'name_en',
		'name_fa',
		'price',
		'is_buyable',
		'is_cashable',
		'is_active',
	];*/

    public function includeUserUnits(Unit $unit): Collection
    {
        $userUnits = $unit->userUnits;

        return $this->collection($userUnits, new UserUnitTransformer($this->request), 'userUnits');
    }
    public function includeAttachments(Unit $unit): Collection
    {
        $attachments = $unit->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}
