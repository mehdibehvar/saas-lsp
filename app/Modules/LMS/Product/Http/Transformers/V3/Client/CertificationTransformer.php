<?php

namespace App\Modules\LMS\Product\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;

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
