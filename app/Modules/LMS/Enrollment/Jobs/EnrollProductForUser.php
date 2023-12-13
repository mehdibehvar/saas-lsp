<?php

namespace App\Modules\LMS\Enrollment\Jobs;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Services\UserProductService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EnrollProductForUser implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private UserProductService $userProductService;

    public function __construct(private Enrollment $enrollment, private Product $targetProduct)
    {
        $this->userProductService = new UserProductService();
    }

    public function handle()
    {
        $user = $this->enrollment->user;
        if ($this->userProductService->getEnrollment($this->targetProduct, $user)) {
            return;
        }

        $gift = Enrollment::gift($this->targetProduct, $user, $this->enrollment);
        $gift->save();
    }
}
