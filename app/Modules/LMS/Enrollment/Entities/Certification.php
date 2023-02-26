<?php

namespace App\Modules\LMS\Enrollment\Entities;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    public $table = 'lms_certifications';

    protected $guarded = [];
}
