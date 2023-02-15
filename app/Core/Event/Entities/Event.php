<?php

namespace App\Core\Event\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read  int $id
 * @property string $module
 * @property string $interface
 * @property string $event
 * @property string $name_en
 * @property string $name_fa
 * @property json $payload
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Event extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];
}
