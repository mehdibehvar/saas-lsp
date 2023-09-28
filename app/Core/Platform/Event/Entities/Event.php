<?php

namespace App\Core\Platform\Event\Entities;

use App\Core\General\Contracts\Events\BusinessEvent;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use Illuminate\Database\QueryException;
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
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Event extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'core_events';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    protected static $events;

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Event', 'رویداد');
	}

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
        } catch (Exception|QueryException $e) {
            self::$events = [];
        }

        return self::$events;
    }
}
