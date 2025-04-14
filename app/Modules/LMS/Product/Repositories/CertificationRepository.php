<?php

namespace App\Modules\LMS\Product\Repositories;

use App\Modules\LMS\Product\Entities\Certification;
use App\Repositories\BaseRepository;

class CertificationRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'enrollment.entity_type' => '=',
        'enrollment.entity_id' => '=',
        'enrollment.user.mobile' => 'like',
        'enrollment.user.email' => 'like',
        'enrollment.user.real_name' => 'like',
        'enrollment.user.display_name' => 'like',
    ];

    public function model()
    {
        return Certification::class;
    }
}
