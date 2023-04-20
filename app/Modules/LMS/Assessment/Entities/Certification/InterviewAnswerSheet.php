<?php

namespace App\Modules\LMS\Assessment\Entities\Certification;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\LMS\Assessment\Enums\CertificationInterviewAnswerSheetStatus;

/**
 * @property-read int id
 * @property-read int user_id
 * @property-read int product_item_id
 * @property-read string description
 * @property-read CertificationInterviewAnswerSheetStatus $status
 * @property-read \Illuminate\Support\Carbon updated_at
 * @property-read \Illuminate\Support\Carbon created_at
 * */
class InterviewAnswerSheet extends Model
{
    use EntityHasMetadataTrait;

    public $table = 'lms_interview_answer_sheets';
    protected $guarded = [];
    protected $casts = [
        'status' => CertificationInterviewAnswerSheetStatus::class,
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Interview answer sheet', 'پاسخنامه مصاحبه');
	}

    public static function new(int $userId, int $productItemId): self
    {
        $interviewAnswerSheet = new self();
        $interviewAnswerSheet->user_id = $userId;
        $interviewAnswerSheet->product_item_id = $productItemId;
        $interviewAnswerSheet->description = '';
        $interviewAnswerSheet->status = CertificationInterviewAnswerSheetStatus::Pending;
        return $interviewAnswerSheet;
    }

    public static function exists(int $userId, int $productItemId): ?self
    {
        return self::where('user_id', $userId)
            ->where('product_item_id', $productItemId)
            ->where('status', CertificationInterviewAnswerSheetStatus::Pending)->first();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'product_item_id');
    }
}
