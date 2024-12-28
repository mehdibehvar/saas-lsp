<?php

namespace App\Core\AutoAction\Http\Controllers;

use App\Core\AutoAction\Entities\AutoAction;
use App\Core\AutoAction\Validators\AutoActionValidator;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventUtility;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\Event\Entities\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutoActionController
{
    public function createOrUpdate(AutoAction $action, Request $request)
    {
        $validator = AutoActionValidator::validateOrFail($request->all());
        $data = $validator->only(['entity_type', 'entity_id', 'event', 'target_actions']);

        $event = Event::query()->find($data['event']);
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $action->created_by = Auth::id();
        $action->event_id = $data['event'];
        $action->entity_type = $data['entity_type'];
        $action->entity_id = $data['entity_id'];
        $action->target_actions = $data['target_actions'];
        $action->condition = ActionConditions::getEventProperties($event, $request);
        $action->save();

        return JsonResponse::success('اقدام اتوماتیک با موفقیت ذخیره شد.');
    }

    public function delete(AutoAction $action)
    {
        $action->delete();

        return JsonResponse::success('اقدام اتوماتیک حذف شد.');
    }
}
