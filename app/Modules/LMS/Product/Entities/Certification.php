<?php

namespace App\Modules\LMS\Product\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certification extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'lms_certifications';

    protected $guarded = [
        'id'
    ];
}
