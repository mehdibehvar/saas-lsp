<?php

namespace App\Core\ShortLink\Entities;

use App\Core\User\Entities\User;
use App\Core\ShortLink\Facades\Link;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $zaya_id
 * @property string $alias
 * @property string $url
 * @property string $short_url
 * @property int $domain_id
 * @property string $entity_type
 * @property int $entity_id
 * @property int $created_by
 * TODO: Update clicks
 * @property int $clicks
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $creator
 * @property-read Model $entity
 */
class ShortLink extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'core_shortlinks';

    protected $guarded = ['id'];

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Short link', 'لینک کوتاه');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function shortUrlHost(): string
    {
        return parse_url($this->short_url)['host'] ?? '';
    }
}
