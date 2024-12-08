<?php

namespace App\Modules\Support\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use App\Modules\Support\Database\Factories\CommunityFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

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
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * relations
 * @property self $parent
 * @property HasMany|Topic[] $topics
 * @property HasMany|self[] $children
 */
class Community extends BaseModel implements HasCoreMedia
{
    use SoftDeletes, HasFactory, HasAttachment, InteractsWithCoreMedia, AppendsAttributesToArray;

    protected $table = 'support_communities';

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];

    public function getAppendToArray(): array
    {
        return ['icon'];
    }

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

    public function getIconAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::ICON, MediaTransformTypeEnum::IMAGE);
    }

    public function getMediaDefaultReplacements(): array
    {
        return [
            MediaCollectionEnum::ICON->value => MediaDefaultsEnum::COMMUNITY->value,
        ];
    }

//    public function getModuleName(): string
//    {
//        return 'support';
//    }
}
