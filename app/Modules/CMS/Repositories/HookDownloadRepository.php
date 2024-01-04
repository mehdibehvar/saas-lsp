<?php

namespace App\Modules\CMS\Repositories;

use App\Modules\CMS\Entities\HookDownload;
use Prettus\Repository\Eloquent\BaseRepository;

class HookDownloadRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'hook_id' => '=',
		'new_user' => 'like',
		'count' => 'like',
	];

    public function model()
    {
        return HookDownload::class;
    }
}
