<?php

namespace App\Modules\Organization\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Organization\Database\Factories\OrganizationFactory;

/**
 * @property-read int $id
 * @property int $owner_id
 * @property int $parent_id
 *
 * @property string $slug
 * @property string $size
 * @property string $name_en
 * @property string $name_fa
 * @property string $logo_url
 * @property string $description
 *
 * @property json $supervisors_id
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read  self $parent
 * @property-read  User $owner
 */
class Organization extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = ['supervisors_id' => 'array'];

    protected static function newFactory()
    {
        return OrganizationFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
}
