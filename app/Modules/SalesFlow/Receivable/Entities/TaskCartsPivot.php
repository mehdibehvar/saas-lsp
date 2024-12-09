<?php

namespace App\Modules\SalesFlow\Receivable\Entities;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $task_id
 * @property int $cart_id
 * @property \Carbon\Carbon $created_at
 */
class TaskCartsPivot extends Pivot
{
    const TABLE_NAME = 'salesflow_task_carts';

    protected $table = self::TABLE_NAME;
}
