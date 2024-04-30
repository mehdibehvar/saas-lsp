<?php

namespace App\Core\Notify\Http\Transformers\V3\Client;

use App\Core\Notify\Entities\Notification;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class NotificationTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'recipients',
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

    public function includeRecipients(Notification $notification): Collection
    {
        $recipients = $notification->recipients;

        return $this->collection($recipients, new NotificationUserTransformer($this->request), 'recipients');
    }

    public function includeTemplate(Notification $notification): Item
    {
        $template = $notification->template;

        return $this->item($template, new NotificationTemplateTransformer($this->request), 'template');
    }

}
