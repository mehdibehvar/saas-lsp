<?php

namespace App\Modules\Marketing\PageEditor\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\User\Entities\User;
use App\Modules\Marketing\PageEditor\Database\Factories\PageMetaFactory;
use App\Modules\Marketing\PageEditor\Enums\MetaType;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read int $id
 *
 * @property int $created_by
 * @property int $updated_by
 *
 * @property MetaType $meta_type
 * @property string $route_name
 * @property string $entity_type
 * @property int $entity_id
 * @property string $meta_key
 * @property object $meta_value
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read User $creator
 * @property-read User $updater
 */
class PageMeta extends BaseModel implements HasCoreMedia
{
    use HasFactory, HasAttachment, InteractsWithCoreMedia;

    protected $table = 'marketing_page_meta';

    protected $guarded = ['id'];

    protected $casts = [
        'meta_type' => MetaType::class,
        'meta_value' => 'object',
    ];

    protected static function newFactory()
    {
        return PageMetaFactory::new();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
