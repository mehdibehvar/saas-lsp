<?php

namespace App\Modules\Gamification\Badge\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use App\Modules\Gamification\Badge\Entities\Badge;

class BadgeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'media'
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'name_en',
		'name_fa',
		'icon_url',
		'is_active',
		'badge_group',
		'order_in_group',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'name_en',
		'name_fa',
		'icon_url',
		'is_active',
		'badge_group',
		'order_in_group',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'name_en',
		'name_fa',
		'icon_url',
		'is_active',
		'badge_group',
		'order_in_group',
	];*/

    public function includeMedia(Badge $badge): Collection
    {
        $media = $badge->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}
