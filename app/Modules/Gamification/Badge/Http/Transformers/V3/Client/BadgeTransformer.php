<?php

namespace App\Modules\Gamification\Badge\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Gamification\Badge\Entities\Badge;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class BadgeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'attachments',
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

    public function includeAttachments(Badge $badge): Collection
    {
        $attachments = $badge->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}
