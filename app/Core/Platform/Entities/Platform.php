<?php

namespace App\Core\Platform\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class Platform extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'core_platform';
    protected $perPage = 20;
    protected $fillable = [
        'slug',
        'type',
        'name_en',
        'name_fa',
        'icon_class',
        'route_name',
        'description',
        'namespace',
        'is_active',
        'parent_id',
        'order'
    ];
    protected $guarded = [];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata
    {
        return new EntityMetadata('Platform', 'ماژول');
    }
}
