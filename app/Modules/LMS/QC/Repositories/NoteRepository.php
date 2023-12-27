<?php

namespace App\Modules\LMS\QC\Repositories;

use App\Modules\LMS\QC\Entities\Note;
use Prettus\Repository\Eloquent\BaseRepository;

class NoteRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'item_id' => '=',
		'second' => '=',
		'note' => 'like',
		'vote_sum' => '=',
		'shared' => 'like',
	];

    public function model()
    {
        return Note::class;
    }
}
