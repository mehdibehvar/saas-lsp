<?php

namespace App\Modules\LMS\Enrollment\Entities;

use App\Core\General\Utilities\Ip;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Jobs\UpdateChapterProgressPercentJob;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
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

    public static function visited(ProductItem $productItem, Enrollment $enrollment, User $user, Ip $ip): void
    {
        $log = self::query()->where([
            'product_item_id' => $productItem->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
        ])->first();

        if ($log) {
            $log->visit_count += 1;
            $log->last_visited_at = Carbon::now();
            $log->ip = $ip;
            $log->save();

            $enrollment->updateProgressPercent()->save();
            $enrollment->updateLastLogDate()->save();
            return;
        }

        self::query()->firstOrCreate([
            'product_item_id' => $productItem->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
        ], [
            'ip' => $ip,
            'first_visited_at' => Carbon::now(),
            'last_visited_at' => Carbon::now(),
            'visit_count' => 1,
        ]);

        $enrollment->updateProgressPercent()->save();
        $enrollment->updateLastLogDate()->save();
    }

    public static function completed(ProductItem $productItem, Enrollment $enrollment, User $user, Ip $ip): void
    {
        $log = self::query()->where([
            'product_item_id' => $productItem->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
        ])->first();

        if ($log) {
            $log->completed_at = Carbon::now();
            $log->ip = $ip;
            $log->save();

            $enrollment->updateProgressPercent()->save();
            $enrollment->updateLastLogDate()->save();
            self::updateChapterProgressPercent($productItem, $enrollment, $user);

            return;
        }

        self::query()->firstOrCreate([
            'product_item_id' => $productItem->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
        ], [
            'ip' => $ip,
            'completed_at' => Carbon::now(),
        ]);


        $enrollment->updateProgressPercent()->save();
        $enrollment->updateLastLogDate()->save();
        self::updateChapterProgressPercent($productItem, $enrollment, $user);
    }

    public static function played(ProductItem $productItem, Enrollment $enrollment, User $user, Ip $ip): void
    {
        $log = self::query()->where([
            'product_item_id' => $productItem->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
        ])->first();

        if ($log) {
            if (is_null($log->first_played_at)) {
                $log->first_played_at = Carbon::now();
            }
            $log->last_played_at = Carbon::now();
            $log->ip = $ip;
            $log->save();

            $enrollment->updateProgressPercent()->save();
            $enrollment->updateLastLogDate()->save();
            self::updateChapterProgressPercent($productItem, $enrollment, $user);
            return;
        }

        self::query()->firstOrCreate([
            'product_item_id' => $productItem->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
        ], [
            'ip' => $ip,
            'first_played_at' => Carbon::now(),
            'last_played_at' => Carbon::now(),
        ]);

        $enrollment->updateProgressPercent()->save();
        $enrollment->updateLastLogDate()->save();
        self::updateChapterProgressPercent($productItem, $enrollment, $user);
    }

    public static function updateChapterProgressPercent(ProductItem $productItem, Enrollment $enrollment, User $user): void
    {
        UpdateChapterProgressPercentJob::dispatch($productItem, $enrollment, $user);
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'product_item_id');
    }
}
