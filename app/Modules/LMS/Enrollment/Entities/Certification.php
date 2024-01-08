<?php

namespace App\Modules\LMS\Enrollment\Entities;

use App\Models\BaseModel;

class Certification extends BaseModel
{
    public $table = 'lms_certifications';

    protected $guarded = [];
}
