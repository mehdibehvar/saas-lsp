<?php

namespace App\Modules\LMS\Enrollment\Services;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentException;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Services\UserProductService;
use Carbon\Carbon;

class EnrollmentLogService
{
    private UserProductService $userProductService;
    public function __construct()
    {
        $this->userProductService = new UserProductService();
    }

    public function log(EnrollmentLogDTO $enrollmentLogDTO): EnrollmentLog
    {
        $enrollment = $this->getUserEnrollment($enrollmentLogDTO);
        if (!$enrollment) {
            throw EnrollmentException::userDoesNotHaveAccessToProduct();
        }

        $log = match ($enrollmentLogDTO->getEnrollmentLogType()) {
            EnrollmentLogType::Visited => $this->visited($enrollment, $enrollmentLogDTO),
            EnrollmentLogType::Played => $this->played($enrollment, $enrollmentLogDTO),
            EnrollmentLogType::Completed => $this->completed($enrollment, $enrollmentLogDTO),
        };

        $this->logChapterProgress($enrollment, $enrollmentLogDTO->getProductItem());

        $this->updateLastLogDateOfEnrollment($enrollment);

        return $log;
    }

    public function logChapterProgress(Enrollment $enrollment, ProductItem $productItem = null): void
    {
        if ($productItem && in_array($productItem->type, [ProductItemType::Chapter, ProductItemType::Heading])) {
            return;
        }

        $query = $enrollment->entity->publishedItems()
            ->where('type', ProductItemType::Chapter)
            ->with(['publishedItems:id,parent_id']);

        if ($productItem) {
            $query->where('id', $productItem->parent_id);
        }

        foreach ($query->select(['id'])->cursor() as $chapter) {
            $publishedProductItemIds = $chapter->publishedItems->pluck('id');
            $enrollmentLogCount = $enrollment->enrollmentLogs()
                ->whereIn('product_item_id', $publishedProductItemIds)
                ->where('user_id', $enrollment->user_id)
                ->whereNotNull('completed_at')
                ->count();

            $enrollmentLogChapter = EnrollmentLog::query()->where([
                'enrollment_id' => $enrollment->id,
                'product_item_id' => $chapter->id,
                'user_id' => $enrollment->user_id,
            ])->first();

            if ($enrollmentLogChapter) {
                $enrollmentLogChapter->update([
                    'progress_percent' => (int) PercentageCalculation::part($enrollmentLogCount)
                    ->whole($publishedProductItemIds->count())
                    ->calculate(),
                ]);
            }

            if (!$enrollmentLogChapter && $enrollmentLogCount !== 0) {
                EnrollmentLog::query()->create([
                    'enrollment_id' => $enrollment->id,
                    'product_item_id' => $chapter->id,
                    'user_id' => $enrollment->user_id,
                    'progress_percent' => (int) PercentageCalculation::part($enrollmentLogCount)
                        ->whole($publishedProductItemIds->count())
                        ->calculate(),
                ]);
            }
        }
        $this->updateEnrollmentProgressPercent($enrollment);
    }

    private function visited(Enrollment $enrollment, EnrollmentLogDTO $enrollmentLogDTO): EnrollmentLog
    {
        $log = $this->getLogOfProductItemForUser($enrollment, $enrollmentLogDTO->getProductItem(), $enrollmentLogDTO->getUser());

        if ($log) {
            $log
                ->addVisit()
                ->updateLastVisitedAt(Carbon::now())
                ->setNewIp($enrollmentLogDTO->getIp())
                ->save();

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
        $log = $this->getLogOfProductItemForUser($enrollment, $enrollmentLogDTO->getProductItem(), $enrollmentLogDTO->getUser());

        if ($log) {
            if (is_null($log->first_played_at)) {
                $log->updateFirstPlayedAt(Carbon::now());
            }
            $log
                ->updateLastPlayedAt(Carbon::now())
                ->setNewIp($enrollmentLogDTO->getIp())
                ->save();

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
        $log = $this->getLogOfProductItemForUser($enrollment, $enrollmentLogDTO->getProductItem(), $enrollmentLogDTO->getUser());

        if ($log && $log->completed_at) {
            return $log;
        }

        if ($log) {
            $log
                ->updateCompletedAt(Carbon::now())
                ->setNewIp($enrollmentLogDTO->getIp())
                ->save();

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

    private function getUserEnrollment(EnrollmentLogDTO $enrollmentLogDTO): ?Enrollment
    {
        $enrollment = $this->userProductService->getEnrollment($enrollmentLogDTO->getProduct(), $enrollmentLogDTO->getUser());
        if ($enrollment) {
            return $enrollment;
        }

        return $this->userProductService->getEnrollment($enrollmentLogDTO->getProductItem(), $enrollmentLogDTO->getUser());
    }

    private function updateEnrollmentProgressPercent(Enrollment $enrollment): void
    {
        $chapters = $enrollment->entity
            ->publishedItems()
            ->select(['id'])
            ->where('type', ProductItemType::Chapter)
            ->with(['publishedItems:id,parent_id'])
            ->get();

        $chapterPublishedItemIds = $chapters->pluck('publishedItems')->flatten()->pluck('id');

        $enrollmentLogCount = $enrollment->enrollmentLogs()
            ->whereIn('product_item_id', $chapterPublishedItemIds)
            ->where('user_id', $enrollment->user_id)
            ->whereNotNull('completed_at')
            ->count();

        $progressPercent = (int) PercentageCalculation::part($enrollmentLogCount)
            ->whole($chapterPublishedItemIds->count())
            ->calculate();
        $enrollment->update(['progress_percent' => $progressPercent]);
    }

    private function updateLastLogDateOfEnrollment(Enrollment $enrollment): bool
    {
        return $enrollment->update([
            'last_log_date' => Carbon::now(),
        ]);
    }

    private function getLogOfProductItemForUser(Enrollment $enrollment, ProductItem $productItem, User $user): ?EnrollmentLog
    {
        return EnrollmentLog::query()->where([
            'product_item_id' => $productItem->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
        ])->first();
    }
}
