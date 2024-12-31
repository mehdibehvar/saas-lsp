<?php

namespace App\Core\Platform\Event\Entities;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Database\Factories\EventFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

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
    use HasFactory;

    protected $table = 'core_events';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    public static function newFactory(): EventFactory
    {
        return EventFactory::new();
    }
}
