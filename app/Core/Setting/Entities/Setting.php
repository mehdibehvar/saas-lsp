<?php

namespace Core\Setting\Entities;

use Illuminate\Database\Eloquent\Model;

class Setting extends model
{
    protected $perPage = 20;
    protected $guarded = [];
}
