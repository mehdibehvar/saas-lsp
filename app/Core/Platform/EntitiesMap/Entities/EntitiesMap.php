<?php

namespace App\Core\Platform\EntitiesMap\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property-read  int $id
 * @property string $table_name
 * @property string $namespace
 * @property array $payload
 */
class EntitiesMap extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'core_entities_map';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    public $timestamps = false;

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('EntitiesMap', 'مپ موجودیت ها');
	}
}
