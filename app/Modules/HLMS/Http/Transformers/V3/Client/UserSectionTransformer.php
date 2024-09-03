<?php

namespace App\Modules\HLMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\HLMS\Entities\UserSection;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\CourseTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\LessonTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\ModuleTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\SectionTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;

class UserSectionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'course',
		'lesson',
		'module',
		'section',
		'enrollments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'section_id',
		'course_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'section_id',
		'course_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'section_id',
		'course_id',
	];*/

    public function includeUser(UserSection $userSection): Item
    {
        $user = $userSection->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

    public function includeCourse(UserSection $userSection): Item
    {
        $course = $userSection->course;

        return $this->item($course, new CourseTransformer($this->request), 'course');
    }

    public function includeLesson(UserSection $userSection): Item
    {
        $lesson = $userSection->lesson;

        return $this->item($lesson, new LessonTransformer($this->request), 'lesson');
    }

    public function includeModule(UserSection $userSection): Item
    {
        $module = $userSection->module;

        return $this->item($module, new ModuleTransformer($this->request), 'module');
    }

    public function includeSection(UserSection $userSection): Item
    {
        $section = $userSection->section;

        return $this->item($section, new SectionTransformer($this->request), 'section');
    }

    public function includeEnrollments(UserSection $userSection): Collection
    {
        $enrollments = $userSection->enrollments;

        return $this->collection($enrollments, new EnrollmentTransformer($this->request), 'enrollments');
    }

}
