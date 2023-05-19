<?php

namespace App\Core\ActionLog\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use App\Core\ActionLog\Enums\ActionLogType;
use App\Core\ActionLog\Utilities\ParseUserAgent;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property int $id
 * @property int $user_id
 * @property string $entity_type
 * @property int $entity_id
 * @property ActionLogType $action
 * @property int $value
 * @property json $info
 *
 * @property Illuminate\Support\Carbon created_at
 * @property Illuminate\Support\Carbon deleted_at
 *
 * Relations:
 * @property User $user
 * @property \Illuminate\Database\Eloquent\Collection $actionLogable
 */
class ActionLog extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'core_action_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'action' => ActionLogType::class,
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Action log', 'لاگ ها');
	}

    public static function add(int $user_id, Model $model, int $action, int $value = null): self
    {
        $log = new self;
        $log->user_id = $user_id;
        $log->entity()->associate($model);
        $log->action = $action;
        $log->value = $value;
        $log->info = array_merge(['ip' => request()->ip()], ParseUserAgent::getUserAgentInfo());

        return $log;
    }

    public function setInfoAttribute($value)
    {
        $this->attributes['info'] = json_encode($value);
    }

    public function getInfoAttribute()
    {
        return json_decode($this->getAttribute('info'), true);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }
}
