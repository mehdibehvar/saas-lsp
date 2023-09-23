<?php

namespace App\Modules\LMS\Enrollment\Services;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Jobs\UpdateChapterProgressPercentJob;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Carbon\Carbon;

class EnrollmentLogService
{
    public function log(EnrollmentLogDTO $enrollmentLogDTO): EnrollmentLog
    {
        $enrollment = $this->getUserEnrollment($enrollmentLogDTO->getProduct(), $enrollmentLogDTO->getUser());
        if (!$enrollment) {
            throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
        }

        $log = $this->{$enrollmentLogDTO->getEnrollmentLogType()->value}($enrollment, $enrollmentLogDTO);

        $this
            ->updateEnrollmentLastLogDate($enrollment)
            ->updateEnrollmentProgress($enrollment)
            ->updateChapterProgress($enrollment, $enrollmentLogDTO);

        return $log;
    }

    public function logChapterProgress(Product $product, ProductItem $productItem, User $user = null, Enrollment $enrollment = null): void
    {
        (new UpdateChapterProgressPercentJob($productItem, $enrollment, $user))->handle();
    }

    private function visited(Enrollment $enrollment, EnrollmentLogDTO $enrollmentLogDTO): EnrollmentLog
    {
        $log = EnrollmentLog::query()->where([
            'product_item_id' => $enrollmentLogDTO->getProductItem()->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $enrollmentLogDTO->getUser()->id,
        ])->first();

        if ($log) {
            $log->visit_count += 1;
            $log->last_visited_at = Carbon::now();
            $log->ip = $enrollmentLogDTO->getIp();
            $log->save();

            return $log;
        }

        return EnrollmentLog::query()->firstOrCreate([
            'product_item_id' => $enrollmentLogDTO->getProductItem()->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $enrollmentLogDTO->getUser()->id,
        ], [
            'ip' => $enrollmentLogDTO->getIp(),
            'first_visited_at' => Carbon::now(),
            'last_visited_at' => Carbon::now(),
            'visit_count' => 1,
        ]);
    }

    private function played(Enrollment $enrollment, EnrollmentLogDTO $enrollmentLogDTO): EnrollmentLog
    {
        $log = EnrollmentLog::query()->where([
            'product_item_id' => $enrollmentLogDTO->getProductItem()->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $enrollmentLogDTO->getUser()->id,
        ])->first();

        if ($log) {
            if (is_null($log->first_played_at)) {
                $log->first_played_at = Carbon::now();
            }
            $log->last_played_at = Carbon::now();
            $log->ip = $enrollmentLogDTO->getIp();
            $log->save();

            return $log;
        }

        return EnrollmentLog::query()->firstOrCreate([
            'product_item_id' => $enrollmentLogDTO->getProductItem()->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $enrollmentLogDTO->getUser()->id,
        ], [
            'ip' => $enrollmentLogDTO->getIp(),
            'first_played_at' => Carbon::now(),
            'last_played_at' => Carbon::now(),
        ]);
    }

    private function completed(Enrollment $enrollment, EnrollmentLogDTO $enrollmentLogDTO): EnrollmentLog
    {
        $log = EnrollmentLog::query()->where([
            'product_item_id' => $enrollmentLogDTO->getProductItem()->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $enrollmentLogDTO->getUser()->id,
        ])->first();

        if ($log) {
            $log->completed_at = Carbon::now();
            $log->ip = $enrollmentLogDTO->getIp();
            $log->save();

            return $log;
        }

        return EnrollmentLog::query()->firstOrCreate([
            'product_item_id' => $enrollmentLogDTO->getProductItem()->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $enrollmentLogDTO->getUser()->id,
        ], [
            'ip' => $enrollmentLogDTO->getIp(),
            'completed_at' => Carbon::now(),
        ]);
    }

    private function getUserEnrollment(Product $product, User $user): ?Enrollment
    {
        return Enrollment::findByUserAndProduct($user->id, $product->id);
    }

    private function updateEnrollmentLastLogDate(Enrollment $enrollment): self
    {
        $enrollment->updateLastLogDate()->save();

        return $this;
    }

    private function updateChapterProgress(Enrollment $enrollment, EnrollmentLogDTO $enrollmentLogDTO): self
    {
        UpdateChapterProgressPercentJob::dispatch($enrollmentLogDTO->getProductItem(), $enrollment, $enrollmentLogDTO->getUser());

        return $this;
    }

    private function updateEnrollmentProgress($enrollment): self
    {
        $enrollment->updateProgressPercent()->save();

        return $this;
    }
}
