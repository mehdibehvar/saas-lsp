<?php

namespace App\Core\ActionLog\Entities;

use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Core\ActionLog\Enums\ActionLogType;
use App\Core\ActionLog\Utilities\ParseUserAgent;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $entity_type
 * @property int $entity_id
 * @property ActionLogType $action
 * @property int $value
 * @property array $info
 *
 * @property Carbon created_at
 * @property Carbon deleted_at
 *
 * Relations:
 * @property User $user
 */
class ActionLog extends BaseModel
{
    protected $table = 'core_action_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'action' => ActionLogType::class,
        'info' => 'array',
    ];

    public static function add(int $user_id, BaseModel $model, int $action, int $value = null): self
    {
        $log = new self;
        $log->user_id = $user_id;
        $log->entity()->associate($model);
        $log->action = $action;
        $log->value = $value;
        $log->info = array_merge(['ip' => request()->ip()], ParseUserAgent::getInfo(request()));

        return $log;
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
