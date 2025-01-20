<?php

namespace App\Core\Platform\Event\Repositories;

use App\Core\Platform\Event\Entities\Event;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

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

    public function findByIds(array $ids): Collection
    {
        return $this->model()::query()
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id')
        ;
    }
}
