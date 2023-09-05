<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Events\ChangedTaskWorkflowState;
use App\Core\BPMS\Http\Filters\WorkflowFilter;
use App\Core\BPMS\Validators\WorkflowValidator;
use App\Core\Comment\Events\CommentCreated;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\Support\Events\TopicCreated;
use Illuminate\Http\Request;

class WorkflowController
{
    public function list(Request $request)
    {
        $workflows = (new WorkflowFilter())
            ->with(['states', 'variables', 'manager'])
            ->search($request->get('s'))
            ->orderBy('created_at')
            ->paginate(config('pagination.default_per_page'));

        return WebResponse::view(
            'modules.bpms.workflow.list',
            compact('workflows')
        );
    }

    public function edit(Workflow $workflow)
    {
        $workflow->load('states', 'states.notificationMessages', 'states.autoActions');
        $event = BusinessEventUtil::getEvent(ChangedTaskWorkflowState::class);
        $conditions = BusinessEventUtil::getConditions(ChangedTaskWorkflowState::class);
        $customVariableKeys = BusinessEventUtil::getCustomVariableKeys(ChangedTaskWorkflowState::class);
        $columns = $event->payload['columns'];
        $workflowStateEvents = Event::query()
            ->whereIn('event', [
                UserRegistered::class, TopicCreated::class, CommentCreated::class,
                EnrolledHLMSCourse::class, EnrolledLMSProduct::class,
            ])
            ->pluck('name_fa', 'id')->toArray();
        $positions = Position::query()
            ->whereIn('name_en', array_merge(...$workflow->states->pluck('allowed_owners')->toArray()))
            ->get(['name_fa', 'name_en']);
        $workflowDistributionPlanAuthorizedOwners = Employee::query()
            ->whereIn('user_id', $workflow->distribution_plan['authorized_owners'] ?? [])
            ->active()
            ->select(['user_id', 'full_name'])
            ->get();

        return WebResponse::view(
            'modules.bpms.workflow.form',
            compact(
                'customVariableKeys', 'columns', 'workflow', 'event',
                'workflowStateEvents', 'workflowDistributionPlanAuthorizedOwners',
                'conditions', 'positions',
            )
        );
    }

    public function createOrUpdate(Request $request, Workflow $workflow)
    {
        $validator = WorkflowValidator::validateOrFail($request->all());
        $data = $validator->only([
            'type', 'allowed_initiators', 'workflow_manager',
            'name_fa', 'name_en', 'max_duration',
        ]);

        $workflow->created_by = UserService::userId();
        $workflow->type = $data['type'];
        $workflow->name_fa = $data['name_fa'];
        $workflow->name_en = $data['name_en'];
        $workflow->max_duration = $data['max_duration'] * 3600;
        $workflow->workflow_manager = $data['workflow_manager'];
        $workflow->allowed_initiators = $data['allowed_initiators'];
        $workflow->save();

        return JsonResponse::success('فرایند با موفقیت ذخیره شد.',
            ['backUrl' => route('bpms.workflow.edit', $workflow->getKey())]
        );
    }

    public function delete(Workflow $workflow)
    {
        $workflow->delete();

        return JsonResponse::success('فرایند با موفقیت حذف شد.');
    }
}
