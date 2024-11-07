<?php

namespace App\Core\Notify\Entities;

use App\Models\Contracts\BaseModelContract;
use App\Models\Traits\CustomRelations;
use Illuminate\Notifications\DatabaseNotification;

class LaravelNotification extends DatabaseNotification implements BaseModelContract
{
    use CustomRelations;

    protected $table = 'laravel_notifications';

    protected $casts = [
        'data' => 'array'
    ];

    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
}
