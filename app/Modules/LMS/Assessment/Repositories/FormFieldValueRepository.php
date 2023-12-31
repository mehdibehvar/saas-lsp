<?php

namespace App\Modules\LMS\Assessment\Repositories;

use App\Modules\LMS\Assessment\Entities\FormFieldValue;
use Prettus\Repository\Eloquent\BaseRepository;

class FormFieldValueRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'form_filed_id' => '=',
		'value' => 'like',
	];

    public function model()
    {
        return FormFieldValue::class;
    }
}
