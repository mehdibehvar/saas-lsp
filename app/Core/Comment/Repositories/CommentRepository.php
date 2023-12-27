<?php

namespace App\Core\Comment\Repositories;

use App\Core\Comment\Entities\Comment;
use Prettus\Repository\Eloquent\BaseRepository;

class CommentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'entity_id' => 'like',
		'entity_type' => 'like',
		'author_email' => 'like',
		'author_name' => 'like',
		'content' => 'like',
		'status' => 'in',
		'created_at' => 'like',
		'updated_at' => 'like',
	];

    public function model()
    {
        return Comment::class;
    }
}
