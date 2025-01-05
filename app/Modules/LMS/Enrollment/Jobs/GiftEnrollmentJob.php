<?php

namespace App\Modules\LMS\Enrollment\Jobs;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Services\UserProductService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GiftEnrollmentJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private UserProductService $userProductService;

    public function __construct(
        private Product $sourceProduct,
        private Product $targetProduct
    ) {
        $this->userProductService = new UserProductService();
    }

    public function handle()
    {
        Enrollment::query()
            ->where('entity_id', $this->sourceProduct->id)
            ->where('entity_type', 'lms_products')
            ->whereNull('refunded_at')
            ->chunkById(100, function ($enrollments) {
                foreach ($enrollments as $enrollment) {
                    $this->register($enrollment);
                }
            });
    }

    private function register(mixed $enrollment): void
    {
        try {
            $user = $enrollment->user;
            if (null !== $this->userProductService->getEnrollment($this->targetProduct, $user)) {
                return;
            }

            $service = new EnrollmentService(
                $this->targetProduct,
                $user,
                EnrollmentType::Product
            );
            $service
                ->setPayAmount(0)
                ->setPayload('gift_because_of', $enrollment->id)
                ->setPayload('gift_source', $this->targetProduct->getMorphClass())
                ->setGift()
                ->save()
            ;
        } catch (\Exception $exception) {

        }
    }
}
