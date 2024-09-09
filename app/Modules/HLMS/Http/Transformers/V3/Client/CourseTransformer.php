<?php

namespace App\Modules\HLMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Http\Transformers\V3\Client\ModuleTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\UserSectionTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;

class CourseTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'modules',
		'creator',
		'logs',
		'enrollments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'created_by',
		'slug',
		'name_en',
		'name_fa',
		'price',
		'status',
		'is_sequential',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'created_by',
		'slug',
		'name_en',
		'name_fa',
		'price',
		'status',
		'is_sequential',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'created_by',
		'slug',
		'name_en',
		'name_fa',
		'price',
		'status',
		'is_sequential',
	];*/

    public function includeModules(Course $course): Collection
    {
        $modules = $course->modules;

        return $this->collection($modules, new ModuleTransformer($this->request), 'modules');
    }

    public function includeCreator(Course $course): Item
    {
        $creator = $course->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeLogs(Course $course): Collection
    {
        $logs = $course->logs;

        return $this->collection($logs, new UserSectionTransformer($this->request), 'logs');
    }

    public function includeEnrollments(Course $course): Collection
    {
        $enrollments = $course->enrollments;

        return $this->collection($enrollments, new EnrollmentTransformer($this->request), 'enrollments');
    }

}
