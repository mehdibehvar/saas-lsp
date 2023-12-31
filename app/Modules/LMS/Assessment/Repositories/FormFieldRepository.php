<?php

namespace App\Modules\LMS\Assessment\Repositories;

use App\Modules\LMS\Assessment\Entities\FormField;
use Prettus\Repository\Eloquent\BaseRepository;

class FormFieldRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'item_id' => '=',
		'type' => 'like',
		'name' => 'like',
		'title' => 'like',
	];

    public function model()
    {
        return FormField::class;
    }
}
