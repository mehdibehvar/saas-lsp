<?php

namespace App\Core\Attachment\Repositories;

use App\Core\Attachment\Entities\Attachment;
use Prettus\Repository\Eloquent\BaseRepository;

class AttachmentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'size' => '=',
		'type' => 'like',
		'created_by' => '=',
	];

    public function model()
    {
        return Attachment::class;
    }
}
