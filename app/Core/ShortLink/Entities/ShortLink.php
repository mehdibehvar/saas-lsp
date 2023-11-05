<?php

namespace App\Core\ShortLink\Entities;

use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\User\Entities\User;
use App\Core\ShortLink\Facades\Link;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $zaya_id
 * @property string $slug
 * @property string $url
 * @property string $short_url
 * @property int $domain_id
 * @property string $entity_type
 * @property int $entity_id
 * @property int $created_by
 * TODO: Update clicks
 * @property int $clicks
 * @property ShortLinkSource $source
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read  Carbon $deleted_at
 *
 * @property-read User $creator
 * @property-read Model $entity
 */
class ShortLink extends Model
{
    use SoftDeletes;

    protected $table = 'core_shortlinks';

    protected $guarded = ['id'];

    protected $casts = [
        'source' => ShortLinkSource::class,
    ];

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
