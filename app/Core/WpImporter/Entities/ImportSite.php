<?php

namespace App\Core\WpImporter\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property-read int $id
 * @property string $site_url
 * @property string $api_key
 * @property array $payload
 * @property string $in_process
 */
class ImportSite extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'import_sites';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Import site', 'سایت ورودی');
	}
}
