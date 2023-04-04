<?php

namespace App\Modules\Support\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Modules\Support\Database\Factories\CommunityFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read int $id
 * @property string $slug
 * @property string $name_en
 * @property string $name_fa
 * @property string $icon_image
 * @property string $icon_code
 * @property string $description
 * @property boolean $is_active
 *
 * relations
 * @property \Illuminate\Database\Eloquent\Collection $topics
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

    public static function getCommunities()
    {
        return Community::query()
            ->where('is_active', '=', 1)
            ->pluck('slug', 'id')->toArray();
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class, 'community_id');
    }
}
