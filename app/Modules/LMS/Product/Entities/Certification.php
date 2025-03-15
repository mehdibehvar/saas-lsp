<?php

namespace App\Modules\LMS\Product\Entities;

use App\Models\BaseModel;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Enums\CertificationLevel;
use App\Modules\LMS\Product\Enums\CertificationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certification extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'lms_certifications';

    protected $guarded = [
        'id'
    ];

    protected $casts = [
        'type' => CertificationType::class,
        'level' => CertificationLevel::class,
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}
