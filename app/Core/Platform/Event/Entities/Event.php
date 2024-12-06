<?php

namespace App\Core\Platform\Event\Entities;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Models\BaseModel;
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
    protected $table = 'core_events';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    protected static $events;

    // TODO: This method violates the principle of not writing methods solely for test purposes.
    // Avoid creating methods used only in tests, as it tightly couples tests with the implementation.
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
