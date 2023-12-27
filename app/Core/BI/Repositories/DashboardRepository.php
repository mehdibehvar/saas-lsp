<?php

namespace App\Core\BI\Repositories;

use App\Core\BI\Entities\Dashboard;
use Prettus\Repository\Eloquent\BaseRepository;

class DashboardRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'slug' => 'like',
		'name_fa' => 'like',
		'name_en' => 'like',
		'order' => 'like',
		'is_active' => 'like',
		'show_in_menu' => 'like',
		'allowed_roles' => 'like',
		'allowed_users' => 'like',
	];

    public function model()
    {
        return Dashboard::class;
    }
}
