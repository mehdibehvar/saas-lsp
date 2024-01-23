<?php

namespace App\Core\Notify\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;

class LaravelNotificationTransformer extends BaseTransformer
{
    protected array $availableIncludes = [];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
        'id',
        'type',
        'notifiable_type',
        'notifiable_id',
        'data',
    ];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
        'id',
        'type',
        'notifiable_type',
        'notifiable_id',
        'data',
    ];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
        'id',
        'type',
        'notifiable_type',
        'notifiable_id',
        'data',
    ];*/


}
