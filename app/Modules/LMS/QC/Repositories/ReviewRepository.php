<?php

namespace App\Modules\LMS\QC\Repositories;

use App\Modules\LMS\QC\DTOs\ReviewDTO;
use App\Modules\LMS\QC\Entities\Review;
use App\Repositories\BaseRepository;

class ReviewRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'entity_id' => '=',
		'entity_type' => '=',
		'status' => 'in',
		'type' => 'in',
	];

    public function model()
    {
        return Review::class;
    }

    public function createReview(ReviewDTO $DTO)
    {
        return $this->create([
            'user_id' => $DTO->getUserId(),
            'entity_type' => $DTO->getEntityType(),
            'entity_id' => $DTO->getEntityId(),
            'rate' => $DTO->getRate(),
            'comment' => $DTO->getComment(),
            'status' => $DTO->getStatus(),
        ]);
    }
}
