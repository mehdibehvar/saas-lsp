<?php

namespace App\Core\Platform\Event\Entities;

use App\Core\General\Contracts\Events\BusinessEvent;
use Illuminate\Database\Eloquent\Model;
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
 * @property json $payload
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Event extends Model
{
    protected $table = 'core_events';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    protected static $events;

    public static function getAllBusinessEvents()
    {
        if (self::$events !== null) {
            return self::$events;
        }

        try {
            self::$events = Cache::remember('business-events', 60 * 60 * 24 * 365, function () {
                return Event::query()
                    ->where('interface', '=', BusinessEvent::class)
                    ->pluck('event')
                    ->toArray();
            });
        } catch (\Exception|QueryException $e) {
            self::$events = [];
        }

        return self::$events;
    }
}
