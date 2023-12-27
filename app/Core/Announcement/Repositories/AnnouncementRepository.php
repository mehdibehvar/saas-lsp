<?php

namespace App\Core\Announcement\Repositories;

use App\Core\Announcement\Entities\Announcement;
use Prettus\Repository\Eloquent\BaseRepository;

class AnnouncementRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'title' => 'like',
		'content' => 'like',
	];

    public function model()
    {
        return Announcement::class;
    }
}
