<?php

namespace App\Modules\LMS\Enrollment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Enrollment\Entities\Certification;

class CertificationTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'username',
		'course_name',
		'grade',
		'hash',
		'user_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'username',
		'course_name',
		'grade',
		'hash',
		'user_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'username',
		'course_name',
		'grade',
		'hash',
		'user_id',
	];*/


}
