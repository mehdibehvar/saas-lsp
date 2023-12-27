<?php

namespace App\Core\Notify\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Notify\Entities\NotificationTemplate;
use App\Core\Notify\Http\Transformers\V3\Client\NotificationTransformer;

class NotificationTemplateTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'notification',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'name',
		'type',
		'vars',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'name',
		'type',
		'vars',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'name',
		'type',
		'vars',
	];*/

    public function includeNotification(NotificationTemplate $notificationTemplate): Item
    {
        $notification = $notificationTemplate->notification;

        return $this->item($notification, new NotificationTransformer($this->request), 'notification');
    }

}
