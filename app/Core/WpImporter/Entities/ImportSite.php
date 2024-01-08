<?php

namespace App\Core\WpImporter\Entities;

use App\Models\BaseModel;

/**
 * @property-read int $id
 * @property string $site_url
 * @property string $api_key
 * @property array $payload
 * @property string $in_process
 */
class ImportSite extends BaseModel
{
    protected $table = 'import_sites';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];
}
