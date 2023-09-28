<?php

namespace App\Modules\LMS\Enrollment\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class Certification extends Model
{
    use EntityHasMetadataTrait;

    public $table = 'lms_certifications';

    protected $guarded = [];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Certification', 'مدرک');
	}
}
