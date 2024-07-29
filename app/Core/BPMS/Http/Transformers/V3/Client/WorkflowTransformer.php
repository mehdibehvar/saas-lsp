<?php

namespace App\Core\BPMS\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\BPMS\Entities\Workflow;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowStateTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowVariableTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\TaskTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\FailureReasonTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class WorkflowTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
		'manager',
		'states',
		'variables',
		'primaryVariable',
		'tasks',
		'failureReasons',
		'attachments',
        'media'
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'created_by',
		'type',
		'name_en',
		'name_fa',
		'is_default',
		'prevent_duplicates',
		'merge_finals_in_one_column',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'created_by',
		'type',
		'name_en',
		'name_fa',
		'is_default',
		'prevent_duplicates',
		'merge_finals_in_one_column',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'created_by',
		'type',
		'name_en',
		'name_fa',
		'is_default',
		'prevent_duplicates',
		'merge_finals_in_one_column',
	];*/

    public function includeCreator(Workflow $workflow): Item
    {
        $creator = $workflow->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeManager(Workflow $workflow): Item
    {
        $manager = $workflow->manager;

        return $this->item($manager, new SafeUserTransformer($this->request), 'manager');
    }

    public function includeStates(Workflow $workflow): Collection
    {
        $states = $workflow->states;

        return $this->collection($states, new WorkflowStateTransformer($this->request), 'states');
    }

    public function includeVariables(Workflow $workflow): Collection
    {
        $variables = $workflow->variables;

        return $this->collection($variables, new WorkflowVariableTransformer($this->request), 'variables');
    }

    public function includePrimaryVariable(Workflow $workflow): Collection
    {
        $primaryVariable = $workflow->primaryVariable;

        return $this->collection($primaryVariable, new WorkflowVariableTransformer($this->request), 'primaryVariable');
    }

    public function includeTasks(Workflow $workflow): Collection
    {
        $tasks = $workflow->tasks;

        return $this->collection($tasks, new TaskTransformer($this->request), 'tasks');
    }

    public function includeFailureReasons(Workflow $workflow): Collection
    {
        $failureReasons = $workflow->failureReasons;

        return $this->collection($failureReasons, new FailureReasonTransformer($this->request), 'failureReasons');
    }

    public function includeAttachments(Workflow $workflow): Collection
    {
        $attachments = $workflow->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(Workflow $workflow): Collection
    {
        $media = $workflow->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

}
