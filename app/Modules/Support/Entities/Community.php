<?php

namespace App\Modules\Support\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Modules\Support\Database\Factories\CommunityFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read int $id
 * @property string $slug
 * @property string $name_en
 * @property string $name_fa
 * @property int $parent_id
 * @property string $icon_image
 * @property string $icon_code
 * @property string $description
 * @property boolean $is_active
 *
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * relations
 * @property self $parent
 * @property HasMany|Topic[] $topics
 * @property HasMany|self[] $children
 */
class Community extends Model
{
    use SoftDeletes, HasFactory, HasAttachment;

    protected $table = 'support_communities';

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];

    protected static function newFactory()
    {
        return CommunityFactory::new();
    }

    public static function findBySlug(string $slug): ?Community
    {
        return self::where('slug', $slug)->first();
    }

    public static function getForSelect($justActive = true): array
    {
        return Community::query()
            ->when($justActive, function (Builder $query) {
                $query->where('is_active', '=', 1);
            })
            ->pluck('slug', 'id')->toArray();
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class, 'community_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->withCount('topics');
    }
}
