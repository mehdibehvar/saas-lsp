<?php

namespace App\Modules\HLMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Http\Transformers\V3\Client\ModuleTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\SectionTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\UserSectionTransformer;
use App\Core\Bookmark\Http\Transformers\V3\Client\BookmarkTransformer;

class LessonTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'module',
		'sections',
		'creator',
		'logs',
		'bookmarks',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'created_by',
		'module_id',
		'name_fa',
		'name_en',
		'order',
		'is_active',
		'is_published',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'created_by',
		'module_id',
		'name_fa',
		'name_en',
		'order',
		'is_active',
		'is_published',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'created_by',
		'module_id',
		'name_fa',
		'name_en',
		'order',
		'is_active',
		'is_published',
	];*/

    public function includeModule(Lesson $lesson): Item
    {
        $module = $lesson->module;

        return $this->item($module, new ModuleTransformer($this->request), 'module');
    }

    public function includeSections(Lesson $lesson): Collection
    {
        $sections = $lesson->sections;

        return $this->collection($sections, new SectionTransformer($this->request), 'sections');
    }

    public function includeCreator(Lesson $lesson): Item
    {
        $creator = $lesson->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeLogs(Lesson $lesson): Collection
    {
        $logs = $lesson->logs;

        return $this->collection($logs, new UserSectionTransformer($this->request), 'logs');
    }

    public function includeBookmarks(Lesson $lesson): Collection
    {
        $bookmarks = $lesson->bookmarks;

        return $this->collection($bookmarks, new BookmarkTransformer($this->request), 'bookmarks');
    }

}
