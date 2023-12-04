<?php

namespace App\Modules\Organization\Entities;

use Illuminate\Support\Carbon;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property-read int $id
 * @property int $organization_id
 * @property string $entity_type
 * @property int $entity_id
 *
 * @property json $payload
 *
 * @property Carbon $expired_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read MorphTo $entity
 */
class OrganizationResource extends Model
{
    protected $table = 'org_organization_resources';

    protected $guarded = ['id'];

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function getPersianTypeAttribute()
    {
        return EntitiesMap::toPersian($this->entity_type);
    }
}
