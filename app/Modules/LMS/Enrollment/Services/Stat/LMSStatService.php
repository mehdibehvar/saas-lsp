<?php

namespace App\Modules\LMS\Enrollment\Services\Stat;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\Core\Media\Entities\MediaLibrary;
use App\Exceptions\StatsException;
use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\ValueObjects\Stat;

class LMSStatService implements StatsModuleInterface
{
    public function __construct(
        public ProductRepository $productRepository,
        public EnrollmentRepository $enrollmentRepository,
    ) {
    }

    /**
     * @throws StatsException
     */
    public function getStats(): StatsCollection
    {
        $statsCollection = StatsCollection::getInstance();

        $statsCollection->add(
            value: new Stat(
                "total_enrollment",
                value: $this->enrollmentRepository
                    ->whereNull('refunded_at')
                    ->count(),
                icon: MediaLibrary::get()->last()
            )
        );

        $statsCollection->add(new Stat(
            "total_cources",
            $this->productRepository
                ->where("is_on_sale", true)
                ->count()
        ));

        $totalCourseSeconds = $this->productRepository
            ->whereNotNull('cache')
            ->get()
            ->sum(fn($product) => data_get($product->cache, 'duration', 0));

        $statsCollection->add(new Stat(
            "total_course_hours",
            intdiv($totalCourseSeconds, 3600)
        ));


        return $statsCollection;
    }

}
