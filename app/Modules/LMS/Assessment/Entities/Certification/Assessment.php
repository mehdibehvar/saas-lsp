<?php

namespace App\Modules\LMS\Assessment\Entities\Certification;

use Carbon\Carbon;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;

/**
 * @property-read int $user_id
 * @property-read int $enrollment_id
 * @property-read int $product_id
 * @property-read int $current_step_id
 * @property-read int $tries
 * @property-read int $xp
 * @property int $type
 * @property int $step
 * @property-read Carbon $finished_at
 *
 * */
class Assessment extends Model
{
    use EntityHasMetadataTrait;

    public $table = 'lms_assessments';

    protected $guarded = [];

    public static function new(int $productId,
                               int $userProductEnrollmentId,
                               int $userId,
                               int $currentStepId = 0,
                               int $tries = 0,
                               int $xp = 0,
                               int $step = 0): self
    {
        $assessment = new self;
        $assessment->user_id = $userId;
        $assessment->enrollment_id = $userProductEnrollmentId;
        $assessment->product_id = $productId;
        $assessment->current_step_id = $currentStepId;
        $assessment->tries = $tries;
        $assessment->xp = $xp;
        $assessment->step = $step;
        return $assessment;
    }

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Assessment', 'ارزیابی');
	}


    public static function findByUserAndProductAndEnrollment(int $userId, int $productId, int $enrollmentId)
    {
        return self::where([
            'user_id' => $userId,
            'product_id' => $productId,
            'enrollment_id' => $enrollmentId,
        ])->first();
    }

    public function hasNotAnySteps(): bool
    {
        return empty($this->assessmentSteps->toArray()) and $this->step == 0;
    }

    public function passedIntro(): bool
    {
        return $this->step > 0;
    }

    public function passedCurrentStep(int $requestedStep): bool
    {
        $lastAssessmentStep = $this->assessmentSteps->last();

        return $this->step != $requestedStep
        and $lastAssessmentStep->status == CertificationAssessmentStepStatus::Result->value
        and !$lastAssessmentStep->passed;
    }

    public function isCurrentStep(int $requestedStep): bool
    {
        return $this->step == $requestedStep;
    }

    /*Relations*/
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function assessmentSteps(): HasMany
    {
        return $this->hasMany(AssessmentStep::class);
    }

    public function productItemAssessmentSteps()
    {
        $assessmentChapter = ProductItem::where('product_id', $this->product->id)
            ->where('type', ProductItemType::Assessment)
            ->orWhere('type', ProductItemType::Contest)
            ->first();

        return ProductItem::where('parent_id', $assessmentChapter->id)->orderBy('order', 'asc');
    }


    /*Accessors*/
    public function getDurationAttribute()
    {
        return Carbon::parse($this->attributes['finished_at'])->sub($this->attributes['created_at']);
    }
}
