<?php

namespace App\Modules\LMS\Enrollment\Entities;

use App\Core\General\Utilities\Ip;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Jobs\UpdateChapterProgressPercentJob;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Product\Entities\ProductItem;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int id
 * @property-read int product_item_id
 * @property-read int enrollment_id
 * @property-read int user_id
 * @property int visit_count
 * @property Carbon|null first_visited_at
 * @property Carbon|null first_played_at
 * @property Carbon|null last_visited_at
 * @property Carbon|null last_played_at
 * @property Carbon|null completed_at
 * @property string ip
 * @property-read Carbon|null updated_at
 * @property-read Carbon|null created_at
 */
class EnrollmentLog extends Model
{
    public $table = 'lms_enrollment_logs';

    protected $guarded = [];

    public static function logs(int $enrollmentId, int $userId, int $productItemId = null): Collection
    {
        $query = self::query()
            ->where('enrollment_id', $enrollmentId)
            ->where('user_id', $userId);

        if ($productItemId) {
            $query->where('product_item_id', $productItemId);
        }

        return $query->get();
    }

    public static function visited(ProductItem $productItem, Enrollment $enrollment, User $user, string $ip): self
    {
        $enrollmentLogDto = new EnrollmentLogDTO(
            $productItem->product,
            $productItem,
            $user,
            $ip,
            EnrollmentLogType::Visited
        );

        return (new EnrollmentLogService())->log($enrollmentLogDto);
    }

    public static function completed(ProductItem $productItem, Enrollment $enrollment, User $user, string $ip): self
    {
        $enrollmentLogDto = new EnrollmentLogDTO(
            $productItem->product,
            $productItem,
            $user,
            $ip,
            EnrollmentLogType::Completed
        );

        return (new EnrollmentLogService())->log($enrollmentLogDto);
    }

    public static function played(ProductItem $productItem, Enrollment $enrollment, User $user, string $ip): self
    {
        $enrollmentLogDto = new EnrollmentLogDTO(
            $productItem->product,
            $productItem,
            $user,
            $ip,
            EnrollmentLogType::Played
        );

        return (new EnrollmentLogService())->log($enrollmentLogDto);
    }

    public function addVisit(): self
    {
        $this->visit_count = +1;

        return $this;
    }

    public function updateFirstVisitedAt(Carbon $carbon): self
    {
        $this->first_visited_at = $carbon;

        return $this;
    }

    public function updateLastVisitedAt(Carbon $carbon): self
    {
        $this->last_visited_at = $carbon;

        return $this;
    }

    public function updateFirstPlayedAt(Carbon $carbon): self
    {
        $this->first_played_at = $carbon;

        return $this;
    }

    public function updateLastPlayedAt(Carbon $carbon): self
    {
        $this->last_played_at = $carbon;

        return $this;
    }

    public function updateCompletedAt(Carbon $carbon): self
    {
        $this->completed_at = $carbon;

        return $this;
    }

    public function setNewIp(string $ip): self
    {
        $this->ip = $ip;

        return $this;
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'product_item_id');
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}
