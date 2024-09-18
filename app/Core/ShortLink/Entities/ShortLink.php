<?php

namespace App\Core\ShortLink\Entities;

use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $provider_id
 * @property string $slug
 * @property string $url
 * @property string $short_url
 * @property int $domain_id
 * @property string $entity_type
 * @property string $title
 * @property int $entity_id
 * @property int $created_by
 * @property ShortLinkSource $source
 * @property int $budget
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read  Carbon $deleted_at
 *
 * @property-read User $creator
 * @property-read BaseModel $entity
 */
class ShortLink extends BaseModel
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
