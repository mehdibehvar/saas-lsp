<?php

namespace App\Core\AutoAction\Http\Controllers;

use App\Core\AutoAction\Entities\AutoAction;
use App\Core\AutoAction\Validators\AutoActionValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class AutoActionController
{
    public function createOrUpdate(AutoAction $action, Request $request)
    {
        $validator = AutoActionValidator::validateOrFail($request->all());
        $data = $validator->only(['entity_type', 'entity_id', 'event', 'target_actions']);

        $event = Event::query()->find($data['event']);
        if (!BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $action->created_by = UserService::userId();
        $action->event_id = $data['event'];
        $action->entity_type = $data['entity_type'];
        $action->entity_id = $data['entity_id'];
        $action->target_actions = $data['target_actions'];
        $action->condition = BusinessEventUtil::getConditionProperties($event, $request->all());
        $action->save();

        return JsonResponse::success('اقدام اتوماتیک با موفقیت ذخیره شد.');
    }

    public function delete(AutoAction $action)
    {
        $action->delete();

        return JsonResponse::success('اقدام اتوماتیک حذف شد.');
    }
}
