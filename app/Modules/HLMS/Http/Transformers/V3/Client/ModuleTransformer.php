<?php

namespace App\Modules\HLMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Http\Transformers\V3\Client\CourseTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\LessonTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\UserSectionTransformer;

class ModuleTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'course',
		'lessons',
		'creator',
		'logs',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'created_by',
		'course_id',
		'name_fa',
		'name_en',
		'order',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'created_by',
		'course_id',
		'name_fa',
		'name_en',
		'order',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'created_by',
		'course_id',
		'name_fa',
		'name_en',
		'order',
		'is_active',
	];*/

    public function includeCourse(Module $module): Item
    {
        $course = $module->course;

        return $this->item($course, new CourseTransformer($this->request), 'course');
    }

    public function includeLessons(Module $module): Collection
    {
        $lessons = $module->lessons;

        return $this->collection($lessons, new LessonTransformer($this->request), 'lessons');
    }

    public function includeCreator(Module $module): Item
    {
        $creator = $module->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeLogs(Module $module): Collection
    {
        $logs = $module->logs;

        return $this->collection($logs, new UserSectionTransformer($this->request), 'logs');
    }

}
