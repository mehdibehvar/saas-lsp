<?php

namespace App\Core\BPMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Http\Transformers\V3\Client\TaskTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\FollowupTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\WorkflowStateTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\FailureReasonTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CouponTransformer;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\PaymentTransformer;

class TaskTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
		'followups',
		'creator',
		'owner',
		'user',
		'workflow',
		'state',
		'failureReason',
		'coupons',
		'payment',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'current_state_position',
		'priority',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'current_state_position',
		'priority',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'current_state_position',
		'priority',
	];*/

    public function includeEntity(Task $task): Item
    {
        $entity = $task->entity;

        return $this->item($entity, new TaskTransformer($this->request), 'entity');
    }
    public function includeFollowups(Task $task): Collection
    {
        $followups = $task->followups;

        return $this->collection($followups, new FollowupTransformer($this->request), 'followups');
    }
    public function includeCreator(Task $task): Item
    {
        $creator = $task->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
    public function includeOwner(Task $task): Item
    {
        $owner = $task->owner;

        return $this->item($owner, new UserTransformer($this->request), 'owner');
    }
    public function includeUser(Task $task): Item
    {
        $user = $task->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeWorkflow(Task $task): Item
    {
        $workflow = $task->workflow;

        return $this->item($workflow, new WorkflowTransformer($this->request), 'workflow');
    }
    public function includeState(Task $task): Item
    {
        $state = $task->state;

        return $this->item($state, new WorkflowStateTransformer($this->request), 'state');
    }
    public function includeFailureReason(Task $task): Item
    {
        $failureReason = $task->failureReason;

        return $this->item($failureReason, new FailureReasonTransformer($this->request), 'failureReason');
    }
    public function includeCoupons(Task $task): Collection
    {
        $coupons = $task->coupons;

        return $this->collection($coupons, new CouponTransformer($this->request), 'coupons');
    }
    public function includePayment(Task $task): Item
    {
        $payment = $task->payment;

        return $this->item($payment, new PaymentTransformer($this->request), 'payment');
    }

}
