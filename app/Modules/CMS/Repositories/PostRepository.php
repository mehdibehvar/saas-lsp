<?php

namespace App\Modules\CMS\Repositories;

use App\Modules\CMS\Entities\Post;
use Prettus\Repository\Eloquent\BaseRepository;

class PostRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'title' => 'like',
        'content' => 'like',
        'meta' => 'like',
        'slug' => 'like',
        'note' => 'like',
        'author_id' => '=',
        'type' => 'in',
        'status' => 'in',
        'persona_ids' => 'in',
    ];

    public function model()
    {
        return Post::class;
    }
}
