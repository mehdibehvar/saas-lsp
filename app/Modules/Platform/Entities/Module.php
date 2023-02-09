<?php

namespace Modules\Platform\Entities;

use Illuminate\Database\Eloquent\Model;

class Module extends model
{
    protected $perPage = 20;
    protected $fillable = [
        'slug',
        'name_en',
        'name_fa',
        'icon_class',
        'route_name',
        'description',
        'is_active',
        'parent_id',
        'order'
    ];
    protected $guarded = [];
}
