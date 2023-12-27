<?php

namespace App\Core\Attachment\Repositories;

use App\Core\Attachment\Entities\HasAttachment;
use Prettus\Repository\Eloquent\BaseRepository;

class HasAttachmentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'attachment_id' => '=',
		'entity_id' => '=',
		'entity_type' => 'like',
	];

    public function model()
    {
        return HasAttachment::class;
    }
}
