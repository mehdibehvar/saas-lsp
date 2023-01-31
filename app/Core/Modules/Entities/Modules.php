<?php

namespace Core\Modules\Entities;

use Illuminate\Database\Eloquent\Model;

class Modules extends model
{
    protected $perPage = 20;
    protected $guarded = [];
}
