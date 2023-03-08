<?php

namespace App\Modules\HR\Shared\Entities;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    public $table = 'hr_employees';

    protected $casts = [
        'infos' => 'array'
    ];

    protected $guarded = [];
}
