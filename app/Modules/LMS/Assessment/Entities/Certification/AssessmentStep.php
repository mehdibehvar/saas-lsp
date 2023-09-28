<?php

namespace App\Modules\LMS\Assessment\Entities\Certification;

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Entities\ProductItemGift;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\LMS\Assessment\Entities\Kata\Question as KataQuestion;
use App\Modules\LMS\Assessment\Entities\Quiz\Question as QuizQuestion;
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\Entities\Kata\AnswerSheet as KataAnswerSheet;
use App\Modules\LMS\Assessment\Entities\Quiz\AnswerSheet as QuizAnswerSheet;
use App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\AssessmentStatus;
use App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\Statuses\ActionStatus;
use App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\Statuses\ResultStatus;
use App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\Statuses\WaitingStatus;
use App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\Statuses\WelcomeStatus;

/**
 * @property-read int $step
 * @property int $item_id
 * @property string $item_type
 * @property int $answer_sheet_id
 * @property string $type
 * @property bool $passed
 * @property int $tries
 * @property-read int xp
 * @property int $status
 * @property-read Achievement[] $achievements
 * @property-read Carbon $suspend_to
 * @property Carbon $result_showed_at
 * @property-read Carbon $result_notified_at
 * @property-read ProductItemGift $gifts
 * @property-read array $gift_ids
 * @property-read Carbon $updated_at
 * @property-read Carbon $created_at
 *
 * Relations
 * @property-read Assessment $assessment
 * */
class AssessmentStep extends Model
{
    use EntityHasMetadataTrait;

    public $table = 'lms_assessment_steps';

    protected $guarded = [];
    /** @var AssessmentStatus $status */
    private $status;

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Assessment step', 'مراحل ارزیابی');
	}

    public static function new(
        Assessment                        $assessment,
        int                               $step = 0,
        string                            $itemType = '',
        CertificationAssessmentStepStatus $status = null,
        bool                              $passed = null
    )
    {
        $assessmentStep = new self;
        $assessmentStep->assessment_id = $assessment->id;
        $assessmentStep->step = $step == 0 ? $assessment->step : $step;

        if (!empty($itemType)) {
            $assessmentStep->item_type = $itemType;
        }
        if (!is_null($status)) {
            $assessmentStep->attributes['status'] = $status->value;
        }
        if (!is_null($passed)) {
            $assessmentStep->passed = $passed;
        }
        return $assessmentStep;
    }

    /*Methods*/
    public function isStepDone(): bool
    {
        return $this->attributes['status'] == CertificationAssessmentStepStatus::from('Result')->value
            and $this->passed == 1;
    }

    public function isWaitTimeFinished(): bool
    {
        return !is_null($this->result_showed_at)
            and $this->result_showed_at->lt(Carbon::now());
    }

    public function clearResultShowedAt(): self
    {
        $this->result_showed_at = null;
        return $this;
    }

    /*Relations*/
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function item()
    {
        if ($this->attributes['item_type'] == 'quiz') {
            return $this->belongsTo(ProductItem::class, 'item_id');
        } elseif ($this->attributes['item_type'] == 'kata') {
            return $this->belongsTo(KataQuestion::class, 'item_id');
        }

        throw new \InvalidArgumentException('Item for this type does not exist');
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class, 'item_id');
    }

    public function kata(): BelongsTo
    {
        return $this->belongsTo(KataQuestion::class, 'item_id');
    }

    public function interviewAnswerSheet(): BelongsTo
    {
        return $this->belongsTo(InterviewAnswerSheet::class, 'answer_sheet_id');
    }

    public function answerSheet(): BelongsTo
    {
        if ($this->attributes['item_type'] == 'quiz') {
            return $this->belongsTo(QuizAnswerSheet::class, 'answer_sheet_id');
        } elseif ($this->attributes['item_type'] == 'kata') {
            return $this->belongsTo(KataAnswerSheet::class, 'answer_sheet_id');
        }elseif ($this->attributes['item_type'] == 'interview'){
            return $this->belongsTo(InterviewAnswerSheet::class, 'answer_sheet_id');
        }

        throw new \InvalidArgumentException('Answer Sheet for this type does not exist');
    }

    /*Statuses*/
    public function transitionTo(AssessmentStatus $status): void
    {
        $this->status = $status;
        $this->status->setAssessmentStep($this);
    }

    public function changeStatusToWelcome(): void
    {
        $this->transitionTo($this->getStatusByObject($this->attributes['status']));
        $this->status->welcome();
        $this->attributes['status'] = CertificationAssessmentStepStatus::from_string('WELCOME')->get_value();
        $this->save();
    }

    public function changeStatusToAction(): void
    {
        $this->transitionTo($this->getStatusByObject($this->attributes['status']));
        $this->status->action();
        $this->attributes['status'] = CertificationAssessmentStepStatus::from_string('ACTION')->get_value();
        $this->save();
    }

    public function changeStatusToWaiting(): void
    {
        $this->transitionTo($this->getStatusByObject($this->attributes['status']));
        $this->status->waiting();
        $this->attributes['status'] = CertificationAssessmentStepStatus::from_string('WAITING')->get_value();
        $this->save();
    }

    public function changeStatusToResult(): void
    {
        $this->transitionTo($this->getStatusByObject($this->attributes['status']));
        $this->status->result();
        $this->attributes['status'] = CertificationAssessmentStepStatus::from_string('RESULT')->get_value();
        $this->save();
    }

    public function setGivenGifts(array $givenGiftsIDs)
    {
        $this->attributes['gift_ids'] = json_encode($givenGiftsIDs);
    }

    private function getStatusByObject(int $status)
    {
        switch ($status) {
            case CertificationAssessmentStepStatus::Welcome:
                return new WelcomeStatus();
            case CertificationAssessmentStepStatus::Action:
                return new ActionStatus();
            case CertificationAssessmentStepStatus::Waiting:
                return new WaitingStatus();
            case CertificationAssessmentStepStatus::Result:
                return new ResultStatus();
        }
    }

    private static function assignQuizOrKataToAssessmentStep(Assessment $assessment, AssessmentStep $assessmentStep)
    {
//        switch ($assessmentStep->step) {
//            case :
//                break;
//        }
    }

    /*Accessors*/
    public function getSuspendToAttribute(): Carbon
    {
        return Carbon::parse($this->attributes['suspend_to']);
    }

    public function getResultShowedAtAttribute(): ?Carbon
    {
        if (is_null($this->attributes['result_showed_at'])) {
            return null;
        }
        return Carbon::parse($this->attributes['result_showed_at']);
    }

    public function getResultNotifiedAtAttribute(): ?Carbon
    {
        if (is_null($this->attributes['result_notified_at']))
            return null;

        return Carbon::parse($this->attributes['result_notified_at']);
    }

    public function getGiftsAttribute(): ?ProductItemGift
    {
        if ($this->attributes['item_type'] == 'quiz') {
            return $this->item()->first()->gifts;
        }

        if ($this->attributes['item_type'] == 'kata') {
            return $this->kata()->first()->productItem->gifts;
        }

        if($this->attributes['item_type'] == 'interview'){
            return $this->interviewAnswerSheet()->first()->productItem->gifts;
        }

        return null;
    }

    public function getGiftIdsInPersianAttribute(): array
    {
        $giftIdsAsArray = json_decode($this->attributes['gift_ids'] ?? '', true) ?? [];

        $gifts = $this->gifts;
        $giftTitles = [];
        foreach ($giftIdsAsArray as $giftName => $giftId) {
            if ($giftName == 'product') {
                $giftTitles['product'] = "دوره {$gifts->product()->title}";
            }
            if ($giftName == 'coupon_package') {
                $couponName = Coupon::find($giftId)->label;
                $couponValue = to_persian_price($gifts->couponPackage()->amount);
                $couponExpiration = to_persian($gifts->couponPackage()->expire_hours);
                $giftTitles['coupon_package'] = "کد تخفیف {$couponName} با ارزش {$couponValue} برای شما به مدت {$couponExpiration} ساعت فعال گردید.";
            }
            if($giftName == 'download'){
                $downloadFile = Download::find($giftId);
                $giftTitles['download'] = " فایل هدیه:     <a target='_blank' href='{$downloadFile->url}'>دانلود فایل</a>";
            }
        }

        return $giftTitles;
    }
}
