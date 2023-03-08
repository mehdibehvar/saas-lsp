<?php

namespace App\Modules\HR\Shared\Entities;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    public $table = 'hr_teams';

    protected $guarded = [];
}
