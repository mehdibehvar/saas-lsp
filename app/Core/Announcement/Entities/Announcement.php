<?php

namespace App\Core\Announcement\Entities;

use App\Core\Platform\Event\Traits\HasEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 *
 * @property string $entity_type
 * @property int $entity_id
 *
 * @property string $title
 * @property string $content
 *
 * @property array $just_for_positions
 * @property array $just_for_users
 * @property array $payload
 *
 * @property Carbon $starts_at
 * @property Carbon $expires_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property null|Model $entity
 */
class Announcement extends Model
{
    use HasEvent;

    protected $table = 'core_announcements';

    protected $casts = [
        'just_for_users' => 'array',
        'just_for_positions' => 'array',
        'payload' => 'array',
    ];

    protected $dates = ['starts_at', 'expires_at'];

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }
}
