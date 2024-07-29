<?php

namespace App\Modules\HLMS\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Http\Transformers\V3\Client\LessonTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\UserSectionTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\QuizTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class SectionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'lesson',
		'creator',
		'userSections',
		'quizzes',
		'attachments',
        'media'
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'created_by',
		'lesson_id',
		'name_fa',
		'name_en',
		'order',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'created_by',
		'lesson_id',
		'name_fa',
		'name_en',
		'order',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'created_by',
		'lesson_id',
		'name_fa',
		'name_en',
		'order',
		'is_active',
	];*/

    public function includeLesson(Section $section): Item
    {
        $lesson = $section->lesson;

        return $this->item($lesson, new LessonTransformer($this->request), 'lesson');
    }

    public function includeCreator(Section $section): Item
    {
        $creator = $section->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeUserSections(Section $section): Collection
    {
        $userSections = $section->userSections;

        return $this->collection($userSections, new UserSectionTransformer($this->request), 'userSections');
    }

    public function includeQuizzes(Section $section): Collection
    {
        $quizzes = $section->quizzes;

        return $this->collection($quizzes, new QuizTransformer($this->request), 'quizzes');
    }

    public function includeAttachments(Section $section): Collection
    {
        $attachments = $section->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(Section $section): Collection
    {
        $medias = $section->media;

        return $this->collection($medias, new MediaTransformer($this->request), 'medias');
    }

}
