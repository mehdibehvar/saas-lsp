<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Notifications\FollowupNotification;
use App\Core\BPMS\Validators\FollowupValidator;
use App\Core\BPMS\Validators\ReferValidator;
use App\Core\BPMS\Validators\SendMessageValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class FollowupController
{
    public function createOrUpdate(Task $task, Followup $followup, Request $request)
    {
        $validator = FollowupValidator::validateOrFail($request->all());
        $data = $validator->only([
            'success_probability', 'next_followup_date',
            'channel', 'state', 'result',
        ]);

        $followup->created_by = UserService::userId();
        $followup->task_id = $task->id;
        $followup->current_state_id = $task->state_id;
        $followup->next_state_id = $data['state'];
        $followup->type = FollowupType::Followup;
        $followup->success_probability = $data['success_probability'];
        $followup->next_followup_date = $data['next_followup_date'];
        $followup->channel = $data['channel'];
        $followup->result = $data['result'];
        $followup->save();

        return JsonResponse::success('پیگیری با موفقیت ثبت شد.');
    }

    public function refer(Task $task, Followup $followup, Request $request)
    {
        $validator = ReferValidator::validateOrFail($request->all());
        $data = $validator->only([
            'refer_to_id', 'state', 'result',
            'next_followup_date',
        ]);

        $followup->created_by = UserService::userId();
        $followup->task_id = $task->id;
        $followup->current_state_id = $task->state_id;
        $followup->next_state_id = $data['state'];
        $followup->type = FollowupType::Refer;
        $followup->next_followup_date = $data['next_followup_date'];
        $followup->result = $data['result'];
        $followup->save();

        return JsonResponse::success('پیگیری با موفقیت ثبت شد.');
    }

    public function sendMessage(Task $task, Followup $followup, Request $request)
    {
        $validator = SendMessageValidator::validateOrFail($request->all());
        $data = $validator->only([
            'content_app', 'content_telegram', 'mail_title',
            'channels', 'content_sms', 'content_mail',
        ]);

        $followup->created_by = UserService::userId();
        $followup->task_id = $task->id;
        $followup->current_state_id = $task->state_id;
        $followup->next_state_id = $task->state_id;
        $followup->type = FollowupType::Notice;
        $followup->payload = $data;
        $followup->save();

        if ($followup->task->user) {
            Notification::send($followup->task->user, new FollowupNotification($followup));
        } elseif (in_array('mail', $data['channels']) && $followup->task->email) {
            Notification::route('mail', $followup->task->email)
                ->notify(new FollowupNotification($followup));
        } elseif (in_array('mobile', $data['channels']) && $followup->task->mobile) {
            Notification::route('sms', $followup->task->mobile)
                ->notify(new FollowupNotification($followup));
        }

        return JsonResponse::success('پیام ارسال شد.');
    }
}
