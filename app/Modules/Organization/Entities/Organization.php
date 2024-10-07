<?php

namespace App\Modules\Organization\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use App\Modules\Organization\Database\Factories\OrganizationFactory;
use App\Modules\Organization\Enums\OrganizationSize;
use App\Modules\Organization\Enums\OrganizationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property int $owner_id
 * @property int $parent_id
 * @property int $max_discount_percent
 *
 * @property string $slug
 * @property string $size
 * @property string $type
 * @property string $name_en
 * @property string $name_fa
 * @property string $logo_url
 * @property string $description
 *
 * @property json $supervisors_id
 * @property json $payload
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read  self $parent
 * @property-read  User $owner
 * @property-read  MorphTo $users
 * @property-read  HasMany $resources
 */
class Organization extends BaseModel implements HasCoreMedia
{
    use HasFactory, HasAttachment, SoftDeletes, InteractsWithCoreMedia, AppendsAttributesToArray;

    protected $table = 'org_organizations';

    protected $guarded = ['id'];

    protected $casts = [
        'supervisors_id' => 'array',
        'size' => OrganizationSize::class,
        'type' => OrganizationType::class,
    ];

    public function getAppendToArray(): array
    {
        return [
            'logo'
        ];
    }

    protected static function newFactory()
    {
        return OrganizationFactory::new();
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(OrganizationResource::class, 'organization_id', 'id');
    }

    public function users(): MorphToMany
    {
        return $this->morphedByMany(User::class, 'entity', 'org_organization_resources');
    }

    public function getLogoAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::LOGO, MediaTransformTypeEnum::IMAGE);
    }
}
