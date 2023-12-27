<?php

namespace App\Modules\Messenger\React\Repositories;

use App\Modules\Messenger\React\Entities\Reaction;
use Prettus\Repository\Eloquent\BaseRepository;

class ReactionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => 'like',
		'user_id' => 'like',
		'reactable_type' => 'like',
		'reactable_id' => '=',
	];

    public function model()
    {
        return Reaction::class;
    }
}
