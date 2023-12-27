<?php

namespace App\Core\ShortLink\Repositories;

use App\Core\ShortLink\Entities\ShortLink;
use Prettus\Repository\Eloquent\BaseRepository;

class ShortLinkRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'provider_id' => '=',
		'slug' => 'like',
		'url' => 'like',
		'short_url' => 'like',
	];

    public function model()
    {
        return ShortLink::class;
    }
}
