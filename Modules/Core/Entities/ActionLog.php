<?php

namespace Modules\Core\Entities;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use JetBrains\PhpStorm\ArrayShape;
use Modules\Core\Enums\ActionLog as EnumActionLog;
use Modules\User\Entities\User;
use WhichBrowser\Parser as UserAgent;

/**
 * @property int $id
 * @property int $user_id
 * @property string $entity_type
 * @property int $entity_id
 * @property EnumActionLog $action
 * @property int $value
 * @property json $info
 * @property Carbon created_at
 * @property Carbon deleted_at
 *
 * Relations:
 * @property User $user
 * @property Collection $actionLogable
 */
class ActionLog extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'action' => EnumActionLog::class,
    ];

    public static function add(int $user_id, Model $model, int $action, int $value = null): self
    {
        $log = new self;
        $log->user_id = $user_id;
        $log->entity()->associate($model);
        $log->action = $action;
        $log->value = $value;
        $log->info = array_merge(['ip' => request()->ip()], self::getUserAgentInfo());

        return $log;
    }

    #[ArrayShape(['device' => "null|string", 'os' => "null|string", 'browser' => "null|string"])]
    private static function getUserAgentInfo(): array
    {
        $userAgent = new UserAgent(getallheaders());

        return [
            'device' => $userAgent->device->type ?? null,
            'os' => $userAgent->os->name ?? null,
            'browser' => $userAgent->browser->name ?? null,
        ];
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
