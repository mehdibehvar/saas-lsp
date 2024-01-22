<?php

namespace App\Modules\LMS\QC\DTOs;

use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use Illuminate\Database\Eloquent\Model;

class ReviewDTO
{
    public function __construct(
        private Model $entity,
        private int $userId,
        private ReviewRate $rate,
        private ?string $comment = null,
        private ReviewStatus $status = ReviewStatus::PublicReview,
    ) {
    }

    public function getEntityId(): int
    {
        return $this->entity->getKey();
    }

    public function getEntityType(): string
    {
        return $this->entity->getMorphClass();
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getRate(): ReviewRate
    {
        return $this->rate;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function getStatus(): ReviewStatus
    {
        return $this->status;
    }
}