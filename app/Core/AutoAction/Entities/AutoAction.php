<?php

namespace App\Core\AutoAction\Entities;

use App\Core\AutoAction\Database\Factories\AutoActionFactory;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read  string $id
 * @property int $created_by
 * @property int $event_id
 * @property string $entity_type
 * @property string $entity_id
 *
 * @property array $target_actions
 * @property array $condition
 * @property array $payload
 *
 * @property Carbon $created_at
 * @property Carbon $updated_ta
 * @property Carbon $deleted_at
 *
 * @property User $creator
 * @property Model $entity
 * @property Event $event
 */
class AutoAction extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'core_auto_actions';

    protected $guarded = ['id'];

    protected $casts = [
        'condition' => 'array',
        'target_actions' => 'array',
        'payload' => 'array',
    ];

    protected static function newFactory()
    {
        return AutoActionFactory::new();
    }

    public function getPersianTargetActions()
    {
        $map = config('autoAction.map');
        $persians = [];
        foreach ($this->target_actions as $action) {
            $persians[] = $map[$action]['to_persian'] ?? $action;
        }

        return $persians;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
