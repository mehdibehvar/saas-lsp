<?php

namespace App\Core\WpImporter\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property-read int $id
 * @property int $site_id
 * @property int $resource_id
 * @property string $resource_type
 * @property string $destination_type
 * @property int $destination_id
 *
 * @property BelongsTo $site
 * @property MorphTo $entity
 */
class ImportLog extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'import_logs';

    protected $guarded = ['id'];


    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Import log', 'لاگ ورودی');
	}

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(ImportSite::class, 'site_id');
    }
}
