<?php

namespace App\Core\Notify\Http\Transformers\V3\Client;

use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class NotificationUserTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'notification',
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'notification_id',
		'user_id',
		'status',
		'try_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'notification_id',
		'user_id',
		'status',
		'try_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'notification_id',
		'user_id',
		'status',
		'try_count',
	];*/

    public function includeNotification(NotificationRecipient $notificationUser): Item
    {
        $notification = $notificationUser->notification;

        return $this->item($notification, new NotificationTransformer($this->request), 'notification');
    }

    public function includeUser(NotificationRecipient $notificationUser): Item
    {
        $user = $notificationUser->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

}
