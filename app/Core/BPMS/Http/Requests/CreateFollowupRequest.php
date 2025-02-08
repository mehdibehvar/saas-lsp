<?php

namespace App\Core\BPMS\Http\Requests;

use App\Core\BPMS\Entities\FailureReason;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\User\Entities\User;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rules\RequiredIf;

class CreateFollowupRequest extends BaseRequest
{
    public function rules(): array
    {
        /** @var WorkflowState $state */
        $state = WorkflowState::query()->find($this->get('state'));
        $stateTable = (new WorkflowState())->getTable();
        $usersTable = (new User())->getTable();
        $failureReasonTable = (new FailureReason())->getTable();

        return [
            'channel' => [
                'required',
                'string',
                'in:'.implode(
                    ',',
                    array_column(FollowupChannel::cases(), 'value')
                )
            ],
            'state' => [
                'required',
                'numeric',
                "exists:{$stateTable},id"
            ],
            'result' => 'required|string',
            'refer_to_id' => "required|numeric|exists:{$usersTable},id",
            'success_probability' => [
                'required',
                'in:'.implode(
                    ',',
                    array_column(SuccessProbability::cases(), 'value')
                ),
            ],
            'priority' => [
                'required',
                'in:'.implode(
                    ',',
                    array_column(TaskPriority::cases(), 'value')
                ),
            ],
            'next_followup_date' => [
                'nullable',
                new RequiredIf(fn () => ! in_array(
                    $state->position,
                    array_merge(StatePosition::finalFailed(), [StatePosition::FinalSuccess])
                )),
                'date',
                'after_or_equal:now'
            ],
            'failureReason' => [
                'nullable',
                new RequiredIf(
                    fn () => in_array($state->position, StatePosition::finalFailed())
                ),
                'numeric',
                "exists:{$failureReasonTable},id",
            ],
            'notice_toggle' => 'nullable|in:on',
            'notice_channel' => [
                'nullable',
                new RequiredIf(
                    fn () => (bool) $this->get('notice-toggle'),
                ),
                'in:sms'
            ],
            'notice_content' => [
                'nullable',
                new RequiredIf(
                    fn () => (bool) $this->get('notice-toggle'),
                ),
                'string',
            ]
        ];
    }

    public function attributes(): array
    {
        return [
            'success_probability' => 'احتمال موفقیت',
            'failureReason' => 'دلیل شکست',
            'refer_to_id' => 'همکار',
            'result' => 'نتیجه پیگیری',
            'notice_channel' => 'چنل ارسال',
            'notice_content' => 'محتوای پیغام',
            'now' => 'هم‌اکنون',
        ];
    }

    public function messages(): array
    {
        return [
            'after_or_equal' => ':attribute باید تاریخی برابر یا بعد از هم‌اکنون باشد.',
        ];
    }
}
