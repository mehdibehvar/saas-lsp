<?php

namespace App\Core\Notify\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property int $created_by
 * @property string $entity_type
 * @property int $entity_id
 * @property string $title
 * @property string $body
 * @property array $channels
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 *
 * Relations
 * @property-read \App\Models\Contracts\BaseModelContract $entity
 * @property-read \App\Core\User\Entities\User $creator
 */
class PredefinedMessage extends Model
{
    protected $table = 'notify_predefined_messages';

    protected $guarded = ['id'];

    protected $casts = [
        'channels' => 'array',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity', 'entity_type', 'entity_id');
    }
}
