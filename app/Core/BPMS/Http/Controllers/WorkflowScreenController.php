<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Validators\TaskValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class WorkflowScreenController
{
    public function toScreen(Request $request)
    {
        $type = $request->get('type');
        $workflow = Workflow::query()
            ->where('type', '=', $type)
            ->latest()->first();
        if (!$workflow) {
            return WebResponse::redirectFailed('bpms.workflow.list', "فرایندی از نوع $type یافت نشد!");
        }

        return WebResponse::redirectWithParameter(
            'bpms.workflow.screen',
            ['workflow' => $workflow->id]
        );
    }

    public function screen(Workflow $workflow, Request $request)
    {
        $currentUser = UserService::user();
        $searchKey = $request->get('s');
        $workflow->load([
            'states.tasks.followups', 'states.tasks.owner',
            'variables', 'states', 'states.tasks.user',
            'states.tasks.entity', 'states.tasks' => function ($query) use ($searchKey) {
                $query->when($searchKey, function (Builder $query) use ($searchKey) {
                    $query->where('full_name', 'LIKE', "%$searchKey%")
                        ->orWhereHas('owner', function (Builder $query) use ($searchKey) {
                            $query->where('display_name', 'LIKE', "%$searchKey%");
                        });
                });
            },
        ]);

        return WebResponse::view(
            'modules.bpms.workflow.screen',
            compact('currentUser', 'workflow')
        );
    }

    public function getForSelectTaskRelatedEntities(Request $request)
    {
        $searchKey = $request->get('s');

        $data = [];
        $lmsProducts = LmsProduct::query()
            ->when($searchKey, function (Builder $query) use ($searchKey) {
                $query->where('title', 'LIKE', "%$searchKey%");
            })->get(['title', 'id'])->toArray();
        foreach ($lmsProducts as $lmsProduct) {
            $lmsProduct['table'] = 'lms_products';
            $lmsProduct['table_fa'] = 'دوره آموزشی';
            $data[] = $lmsProduct;
        }
        $hlmsCourses = HLMSCourse::query()
            ->select(['id', 'name_fa as title'])
            ->when($searchKey, function (Builder $query) use ($searchKey) {
                $query->where('name_fa', 'LIKE', "%$searchKey%");
            })->get(['title', 'id'])->toArray();
        foreach ($hlmsCourses as $hlmsCourse) {
            $hlmsCourse['table'] = 'hlms_courses';
            $hlmsCourse['table_fa'] = 'دوره آموزشی HLMS';
            $data[] = $hlmsCourse;
        }
        $surveyItems = SurveyItem::query()
            ->where('type', '=', SurveyItemType::Payment->value)
            ->when($searchKey, function (Builder $query) use ($searchKey) {
                $query->where('title', 'LIKE', "%$searchKey%");
            })->get(['title', 'id'])->toArray();
        foreach ($surveyItems as $surveyItem) {
            $surveyItem['table'] = 'survey_items';
            $surveyItem['table_fa'] = 'پرسشنامه';
            $data[] = $surveyItem;
        }
        $shopProducts = ShopProduct::query()
            ->select(['id', 'title_fa as title'])
            ->when($searchKey, function (Builder $query) use ($searchKey) {
                $query->where('title_fa', 'LIKE', "%$searchKey%");
            })->get(['title', 'id'])->toArray();
        foreach ($shopProducts as $shopProduct) {
            $shopProduct['table'] = 'shop_products';
            $shopProduct['table_fa'] = 'محصول فروشگاه';
            $data[] = $shopProduct;
        }

        return JsonResponse::success('', compact('data'));
    }

    public function createOrUpdate(Workflow $workflow, Task $task, Request $request)
    {
        $validator = TaskValidator::validateOrFail($request->all());
        $data = $validator->only([
            'priority', 'variable_values', 'next_followup_date',
            'description', 'entity_type', 'entity_id', 'state',
            'owner', 'full_name', 'mobile', 'email',
        ]);

        /* @var User $user */
        $user = User::query()
            ->where('email', '=', $data['email'])
            ->orWhere('mobile', '=', $data['mobile'])
            ->first();

        /* @var WorkflowState $state */
        $state = WorkflowState::query()->find($data['state']);

        $task->workflow_id = $workflow->id;
        $task->created_by = UserService::userId();
        $task->entity_type = $data['entity_type'];
        $task->entity_id = $data['entity_id'];
        $task->owner_id = $data['owner'] ?? UserService::userId();
        $task->state_id = $state->id;
        $task->current_state_position = $state->position;
        $task->user_id = $user?->id;
        $task->full_name = $data['full_name'];
        $task->mobile = $data['mobile'];
        $task->email = $data['email'];
        $task->description = $data['description'] ?? '';
        $task->priority = $data['priority'] ?? TaskPriority::Medium;
        $task->variable_values = $data['variable_values'];
        $task->next_followup_date = $data['next_followup_date'];
        $task->must_done_at = now()->addSeconds($workflow->max_duration);
        $task->save();

        return JsonResponse::success('تسک با موفقیت ذخیره شد.');
    }

    public function getTaskModal(Workflow $workflow, Task $task)
    {
        $workflow->load('states');
        $task->load('state', 'creator');
        $nextTask = $workflow->tasks()
            ->where('id', '!=', $task->id)
            ->where('next_followup_date', '>', $task->next_followup_date)
            ->orderBy('next_followup_date')
            ->first();
        $userFollowups = Followup::query()
            ->with('task')
            ->whereHas('task', function (Builder $query) use ($task) {
                $query->where('mobile', '=', $task->mobile)
                    ->orWhere('email', '=', $task->email)
                    ->orWhere('user_id', '=', $task->user_id);
            })
            ->orderByDesc('created_at')
            ->get();

        $html = WebResponse::viewRender(
            'modules.bpms.workflow.task-modal._modal',
            compact('task', 'workflow', 'nextTask', 'userFollowups')
        );

        return JsonResponse::success('', compact('html'));
    }
}
