<?php

namespace App\Modules\LMS\Enrollment\Services;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Carbon\Carbon;

class EnrollmentLogService
{
    public function log(EnrollmentLogDTO $enrollmentLogDTO): EnrollmentLog
    {
        $enrollment = $this->getUserEnrollment($enrollmentLogDTO->getProduct(), $enrollmentLogDTO->getUser());
        if (!$enrollment) {
            throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
        }

        $log = match ($enrollmentLogDTO->getEnrollmentLogType()) {
            EnrollmentLogType::Visited => $this->visited($enrollment, $enrollmentLogDTO),
            EnrollmentLogType::Played => $this->played($enrollment, $enrollmentLogDTO),
            EnrollmentLogType::Completed => $this->completed($enrollment, $enrollmentLogDTO),
        };

        $this->updateEnrollmentLastLogDate($enrollment);
        $this->updateEnrollmentProgress($enrollment);
        $this->logChapterProgress($enrollmentLogDTO->getProduct(), $enrollmentLogDTO->getProductItem(), $enrollmentLogDTO->getUser(), $enrollment);

        return $log;
    }

    public function logChapterProgress(Product $product, ProductItem $productItem, User $user, Enrollment $enrollment): bool
    {
        if (in_array($productItem->type, [
            ProductItemType::Chapter,
            ProductItemType::Heading
        ])) {
            return false;
        }

        $chapter = ProductItem::find($productItem->parent_id);

        $itemsCount = $this->getChapterItemsCount($product, $chapter);

        $enrollmentLogsCount = $this->getUserCompletedEnrollmentLogsCount($enrollment, $user, $chapter);

        $effectedLog = EnrollmentLog::query()
            ->where('enrollment_id', $enrollment->id)
            ->where('product_item_id', $chapter->id)
            ->where('user_id', $user->id)
            ->updateOrCreate([
                'enrollment_id' => $enrollment->id,
                'product_item_id' => $chapter->id,
                'user_id' => $user->id,
            ], [
                'progress_percent' => PercentageCalculation::part($enrollmentLogsCount)->whole($itemsCount)->calculate(),
            ]);

        return ($effectedLog instanceof EnrollmentLog) ? true : $effectedLog;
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
                $log->updateFirstVisitedAt(Carbon::now());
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

    private function getUserEnrollment(Product $product, User $user): ?Enrollment
    {
        return Enrollment::findByUserAndProduct($user->id, $product->id);
    }

    private function updateEnrollmentLastLogDate(Enrollment $enrollment): bool
    {
        return $enrollment->updateLastLogDate()->save();
    }

    private function updateEnrollmentProgress($enrollment): bool
    {
        $enrollmentLogCount = ProductItem::query()
            ->join('lms_enrollment_logs', 'lms_product_items.id', '=', 'lms_enrollment_logs.product_item_id')
            ->selectRaw('count(lms_product_items.id) as lms_product_items_ids')
            ->whereNotIn('lms_product_items.type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->where('lms_enrollment_logs.enrollment_id', $enrollment->id)
            ->whereNotNull('lms_product_items.published_at')
            ->whereNotNull('lms_enrollment_logs.completed_at')
            ->count();

        $productItemCount = $enrollment
            ->entity
            ->items()
            ->whereNotIn('type', [
                ProductItemType::Heading,
                ProductItemType::Chapter,
            ])
            ->whereNotNull('published_at')
            ->count();

        $progressPercent = PercentageCalculation::part($enrollmentLogCount)->whole($productItemCount)->calculate();
        $enrollment->progress_percent = $progressPercent;
        return $enrollment->save();
    }

    private function getChapterItemsCount(Product $product, ProductItem $chapter): int
    {
        if ($chapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item is not a chapter');
        }

        return ProductItem::query()
            ->where('product_id', $product->id)
            ->where('parent_id', $chapter->id)
            ->whereNotNull('published_at')
            ->count();
    }

    private function getUserCompletedEnrollmentLogsCount(Enrollment $enrollment, User $user, ProductItem $chapter): int
    {
        if ($chapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item is not a chapter');
        }

        return ProductItem::query()
            ->join('lms_enrollment_logs', 'lms_product_items.id', '=', 'lms_enrollment_logs.product_item_id')
            ->selectRaw('count(lms_product_items.id) as lms_product_items_ids')
            ->where('lms_product_items.product_id', $enrollment->entity->id)
            ->where('lms_product_items.parent_id', $chapter->id)
            ->where('lms_enrollment_logs.enrollment_id', $enrollment->id)
            ->where('lms_enrollment_logs.user_id', $user->id)
            ->whereNotNull('lms_product_items.published_at')
            ->whereNotNull('lms_enrollment_logs.completed_at')
            ->count();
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
