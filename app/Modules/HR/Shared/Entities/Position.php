<?php

namespace App\Modules\HR\Shared\Entities;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    public $table = 'hr_positions';

    protected $casts = [
        'team_ids' => 'array',
    ];

    protected $guarded = [];
}
