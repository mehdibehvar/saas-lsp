<?php

namespace Core\Module\Entities;

use Illuminate\Database\Eloquent\Model;

class Module extends model
{
    protected $perPage = 20;
    protected $guarded = [];
}
