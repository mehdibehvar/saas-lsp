<?php

namespace App\Modules\Marketing\PageMeta\Entities;

use App\Core\User\Entities\User;
use App\Modules\Marketing\PageMeta\Database\Factories\PageMetaFactory;
use App\Modules\Marketing\PageMeta\Enums\MetaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\Marketing\PageMeta\Database\Factories\UserBadgeFactory;

/**
 * @property-read int $id
 * @property int $created_by
 * @property int $updated_by
 * @property string $route_name
 * @property string $entity_type
 * @property int $entity_id
 * @property MetaType $meta_type
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read User $creator
 * @property-read User $updater
 */
class PageMeta extends Model
{
    use HasFactory;

    protected $table = 'marketing_page_meta';

    protected $guarded = ['id'];

    protected $casts = ['meta_type' => MetaType::class];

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
