<?php

namespace App\Modules\HR\Shared\Entities;

use App\Core\Term\Entities\HasTerm;
use App\Models\BaseModel;

class JobPosition extends BaseModel
{
    use HasTerm;

    public $table = 'hr_job_positions';

    protected $guarded = ['id'];

    protected $casts = [
        'city' => 'array',
        'age' => 'array',
    ];
}
