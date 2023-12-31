<?php

namespace App\Core\Notify\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Http\Transformers\V3\Client\NotificationUserTransformer;
use App\Core\Notify\Http\Transformers\V3\Client\NotificationTemplateTransformer;

class NotificationTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'notifier',
		'notifiers',
		'template',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'notification_template_id',
		'title',
		'type',
		'message',
		'status',
		'visibility',
		'success_count',
		'failed_count',
		'last_try_time',
		'max_try_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'notification_template_id',
		'title',
		'type',
		'message',
		'status',
		'visibility',
		'success_count',
		'failed_count',
		'last_try_time',
		'max_try_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'notification_template_id',
		'title',
		'type',
		'message',
		'status',
		'visibility',
		'success_count',
		'failed_count',
		'last_try_time',
		'max_try_count',
	];*/

    public function includeNotifier(Notification $notification): Item
    {
        $notifier = $notification->notifier;

        return $this->item($notifier, new NotificationUserTransformer($this->request), 'notifier');
    }
    public function includeNotifiers(Notification $notification): Collection
    {
        $notifiers = $notification->notifiers;

        return $this->collection($notifiers, new NotificationUserTransformer($this->request), 'notifiers');
    }
    public function includeTemplate(Notification $notification): Item
    {
        $template = $notification->template;

        return $this->item($template, new NotificationTemplateTransformer($this->request), 'template');
    }

}
