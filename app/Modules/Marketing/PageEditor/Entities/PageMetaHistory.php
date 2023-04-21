<?php

namespace App\Modules\Marketing\PageEditor\Entities;

use App\Core\User\Entities\User;
use App\Modules\Marketing\PageEditor\Enums\MetaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property int $created_by
 * @property string $route_name
 * @property string $entity_type
 * @property int $entity_id
 * @property MetaType $meta_type
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read User $creator
 */
class PageMetaHistory extends Model
{
    protected $table = 'marketing_page_meta_history';

    protected $guarded = ['id'];

    protected $casts = ['meta_type' => MetaType::class];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
