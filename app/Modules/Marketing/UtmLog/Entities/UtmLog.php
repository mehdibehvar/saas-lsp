<?php

namespace App\Modules\Marketing\UtmLog\Entities;

use App\Core\User\Entities\User;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\Marketing\UtmLog\Database\Factories\UtmLogFactory;
use App\Modules\Marketing\UtmLog\DTOs\UtmLogData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 *
 * @property int $user_id
 * @property string $entity_type
 * @property int $entity_id
 * @property string $campaign
 * @property string $source
 * @property string $medium
 * @property string $ip
 * @property string $device
 * @property array $user_agent_info
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $user
 * @property-read Model $entity
 */
class UtmLog extends Model
{
    use HasFactory;

    protected $table = 'marketing_utm_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'user_agent_info' => 'array'
    ];

    protected static function newFactory()
    {
        return UtmLogFactory::new();
    }

    public function prepareUtmLog(UtmLogData $data): self
    {
        $this->entity_id = $data->entity->getKey();
        $this->entity_type = $data->entity->getMorphClass();
        $this->user_id = $data->userId;
        $this->campaign = $data->campaign;
        $this->source = $data->source;
        $this->device = $data->device;
        $this->ip = $data->ip;
        $this->medium = $data->medium;
        $this->user_agent_info = $data->userAgentInfo;

        return $this;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'slug', 'campaign');
    }
}
