<?php

namespace App\Core\Platform\Event\Repositories;

use App\Core\Platform\Event\Entities\Event;
use Prettus\Repository\Eloquent\BaseRepository;

class EventRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'module' => 'like',
		'interface' => 'like',
		'event' => 'like',
		'name_en' => 'like',
		'name_fa' => 'like',
	];

    public function model()
    {
        return Event::class;
    }
}
