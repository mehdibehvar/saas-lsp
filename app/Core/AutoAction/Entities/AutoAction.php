<?php

namespace App\Core\AutoAction\Entities;

use App\Core\AutoAction\Database\Factories\AutoActionFactory;
use App\Core\AutoAction\Enums\AutoActionType;
use App\Core\Platform\Event\Entities\Event;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read  string $id
 * @property int $event_id
 * @property string $target_action
 *
 * @property AutoActionType $type
 * @property array $conditions
 * @property array $payload
 *
 * @property Carbon $created_at
 * @property Carbon $updated_ta
 * @property Carbon $deleted_at
 *
 * @property Event $event
 */
class AutoAction extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'core_auto_actions';

    protected $guarded = ['id'];

    protected $casts = [
        'conditions' => 'array',
        'payload' => 'array',
        'type' => AutoActionType::class,
    ];

    protected static function newFactory()
    {
        return AutoActionFactory::new();
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
