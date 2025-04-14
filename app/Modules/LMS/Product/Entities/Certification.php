<?php

namespace App\Modules\LMS\Product\Entities;

use App\Models\BaseModel;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Enums\CertificationAction;
use App\Modules\LMS\Product\Enums\CertificationLevel;
use App\Modules\LMS\Product\Enums\CertificationType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $enrollment_id
 * @property CertificationType $type
 * @property CertificationLevel $level
 * @property int|null $duration_hours
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 *
 * Relations
 * @property-read Enrollment $enrollment
 */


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
        'action' => CertificationAction::class,
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}
