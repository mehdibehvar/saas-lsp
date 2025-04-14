<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\DTOs\CertificationActionDTO;
use App\Modules\LMS\Product\Events\IssuanceCertification;
use App\Modules\LMS\Product\Repositories\CertificationRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CreateCertificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private Enrollment $enrollment,
        private CertificationActionDTO $dto,
        private User $currentUser
    )
    {
    }

    public function handle()
    {
        $certification = resolve(CertificationRepository::class)->create([
            'type'           => $this->dto->type,
            'level'          => $this->dto->level,
            'duration_hours' => $this->dto->durationHours,
            'enrollment_id'  => $this->enrollment->id,
        ]);

        event(new IssuanceCertification($certification, $this->currentUser));
    }
}
