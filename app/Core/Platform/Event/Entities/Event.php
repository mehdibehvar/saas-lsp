<?php

namespace App\Core\Platform\Event\Entities;

use App\Models\BaseModel;
use Illuminate\Support\Carbon;

/**
 * @property-read  int $id
 * @property string $module
 * @property string $interface
 * @property string $event
 * @property string $name_en
 * @property string $name_fa
 * @property array $payload
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Event extends BaseModel
{
    protected $table = 'core_events';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];
}
