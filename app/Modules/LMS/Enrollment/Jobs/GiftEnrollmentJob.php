<?php

namespace App\Modules\LMS\Enrollment\Jobs;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GiftEnrollmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private Product $sourceProduct, private Product $targetProduct)
    {
    }

    public function handle()
    {
        Enrollment::query()
            ->where('entity_id', $this->sourceProduct->id)
            ->where('entity_type', 'lms_products')
            ->whereNull('refunded_at')
            ->chunkById(100, function ($enrollments) {
                foreach ($enrollments as $enrollment) {
                    EnrollProductForUser::dispatch($enrollment, $this->targetProduct);
                }
            });
    }
}
