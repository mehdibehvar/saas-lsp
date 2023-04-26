<?php

namespace App\Modules\Marketing\PageEditor\Entities;

use App\Core\User\Entities\User;
use App\Modules\Marketing\PageEditor\Enums\MetaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 *
 * @property int $created_by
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
 */
class PageMetaHistory extends Model
{
    protected $table = 'marketing_page_meta_history';

    protected $guarded = ['id'];

    protected $casts = [
        'meta_type' => MetaType::class,
        'meta_value' => 'object',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function recordHistory(PageMeta $pageMeta)
    {
        $history = new self;
        $history->created_by = $pageMeta->updated_by ?: $pageMeta->created_by;
        $history->route_name = $pageMeta->route_name;
        $history->entity_type = $pageMeta->entity_type;
        $history->entity_id = $pageMeta->entity_id;
        $history->meta_type = $pageMeta->meta_type;
        $history->meta_key = $pageMeta->meta_key;
        $history->meta_value = $pageMeta->meta_value;
        $history->save();
    }
}
