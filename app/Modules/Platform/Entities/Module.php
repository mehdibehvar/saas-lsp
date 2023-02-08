<?php

namespace Modules\Platform\Entities;

use Illuminate\Database\Eloquent\Model;

class Module extends model
{
    protected $perPage = 20;
    protected $guarded = [];
}
