<?php

namespace App\Modules\Gamification\Unit\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use App\Modules\Gamification\Unit\Entities\Unit;

class UnitTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'userUnits',
        'media'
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

    public function includeMedia(Unit $unit): Collection
    {
        $media = $unit->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}
