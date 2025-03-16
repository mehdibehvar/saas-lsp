<form class="content row" method="post" data-jsc="ajax-form" enctype="multipart/form-data"
    action="{{ isset($taskInfo) ? safe_route('bpms.workflow.task.update', ['task' => $taskInfo->id, 'workflow' => $workflow->id]) : safe_route('bpms.workflow.task.store', ['workflow' => $workflow->id]) }}"
    data-after-failed="manualTaskAfterFailedAction" data-without-toast="true"
    data-after-success="{{ $afterSuccess ?? 'refresh' }}" {{ $actionData ?? '' }}>
    @csrf
    <input type="hidden" name="validate_task_assignment_route"
        value="{{ safe_route('core.bpms.api.admin.v3.workflow.task.assignment.guard', $workflow->id) }}">
    @if(!isset($taskInfo))
    <input type="hidden" name="source" value="ثبت دستی">
    @endif
    @if(isset($task))
    <input type="hidden" name="owner" value="{{ $task->owner_id }}">
    <input type="hidden" name="state" value="{{ $task->state_id }}">
    <input type="hidden" name="next_followup_date" value="{{ $task->next_followup_date?->format('Y-m-d H:i:s') }}">
    <input type="hidden" name="priority" value="{{ $task->priority->value }}">
    <input type="hidden" name="pinned" value="{{ $task->pinned ? 'on' : '' }}">
    @endif
    <div class="errors-alert-box">
        <div class="errors-alert d-none alert bg-danger  flex-column align-items-start gap-1"></div>
    </div>
    <div class="col-xxl-4 col-md-6">
        <div class="input-group">
            <label>کاربر</label>
            <select name="user" class="select2-template" data-template="users"
                data-ajax_url="{{ safe_route('core.user.getForSelect') }}" data-jsc="ajax-request-onChange"
                data-after-success="closure" data-fn="afterSelectedUser" data-target=".task-form-wrapper"
                data-ajax_request='{"route":"{{ safe_route('bpms.workflow.task.updateForm', $workflow->id) }}"}'>
                @if(isset($task) && $task->user)
                    <option value="{{ $task->user_id }}">{{ $task->user->full_name }}</option>
                @elseif(isset($user) && $user->id)
                    <option value="{{ $user->id }}">{{ $user->full_name }}</option>
                @endif
            </select>
        </div>
    </div>
    <div class="col-xxl-4 col-md-6">
        <div class="input-group">
            <label>نام</label>
            @isset($task)
            <input type="text" name="full_name" value="{{ $task->full_name ?? '' }}">
            @else
            <input type="text" name="full_name" value="{{ $user->full_name ?? '' }}">
            @endif
        </div>
    </div>
    <div class="col-xxl-4 col-md-6">
        <div class="input-group">
            <label>موبایل</label>
            <input type="text" class="ltr" name="mobile" value="{{ $user->mobile ?? ($taskInfo->mobile ?? '') }}"
                   required oninvalid="this.setCustomValidity('لطفا شماره موبایل را وارد کنید')"
                   oninput="this.setCustomValidity('')">
        </div>
    </div>
    @if(setting('crm_has_email_field', false))
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>ایمیل</label>
            <input type="text" class="ltr" name="email" value="{{ $user->email ?? ($taskInfo->email ?? '') }}">
        </div>
    </div>
    @endif

    <div class="col-xxl-4 col-md-6">
        <div class="input-group">
            <label>انتخاب محصول</label>
            <select name="related_to" class="related_to select2-standard" required="required" oninvalid="this.setCustomValidity('لطفا محصول را انتخاب کنید')" oninput="this.setCustomValidity('')"
                data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
                @if(isset($taskInfo))
                <option value="{{ $taskInfo->merged_entity_type_entity_id }}">{{ $taskInfo->entity_title }}</option>
                @endif
            </select>
            <input type="hidden" name="entity_type" value="{{ $taskInfo->entity_type ?? '' }}">
            <input type="hidden" name="entity_id" value="{{ $taskInfo->entity_id ?? '' }}">
        </div>
    </div>

    @if(!isset($task))
    <div class="col-xxl-4 col-md-6">
        <div class="input-group">
            <label>مسئول پیگیری</label>
            <select name="owner" class="select2-template" data-template="users"
                data-ajax_url="{{ safe_route('bpms.workflow.task.available.owners', $workflow->id) }}">
                @if(isset($taskInfo) && $taskInfo->owner_display_name)
                <option value="{{ $taskInfo->owner_id }}">{{ $taskInfo->owner_display_name }}</option>
                @elseif(isset($currentUser))
                <option value="{{ $currentUser->id }}">{{ $currentUser->display_name }}</option>
                @endif
            </select>
        </div>
    </div>
    <div class="col-xxl-4 col-md-6">
        <div class="input-group">
            <label>سورس تسک</label>
            <select name="source_title" class="select2" data-placeholder="انتخاب کنید">
                <option value=""></option>
                @foreach($sources as $source)
                <option value="{{ $source->title }}" {{ isset($taskInfo) && $taskInfo->source_id === $source->id ? 'selected' : '' }}>{{ $source->title }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @endif

    <div class="col-12 pb-3">
        <div class="d-flex flex-column gap-2">
            <label class="fw-700">توضیحات</label>
            <textarea name="description" rows="2"
                class="">{!! $taskInfo->description_for_textarea ?? '' !!}</textarea>
        </div>
    </div>

    @if(!isset($task))
        <div class="col-xxl-4 col-md-6">
            <div class="input-group">
                <label>وضعیت</label>
                <select name="state" class="select2">
                    @foreach($workflow->states as $state)
                    <option {{ isset($taskInfo) && $taskInfo->state_id == $state->id ? 'selected' : '' }}
                        value="{{ $state->id }}">{{ $state->name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-xxl-4 col-md-6">
            <div class="input-group">
                <label>اولویت</label>
                <select name="priority" class="select2">
                    @foreach($taskPriority as $case)
                    <option
                        {{ (!isset($task) && $case->isMedium()) || (isset($task) && $task->priority == $case) ? 'selected' : '' }}
                        value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-xxl-4 col-md-6">
            <div class="input-group">
                <label>زمان پیگیری</label>
                <input type="text" name="next_followup_date" autocomplete="off" required="required"
                    class="datepicker-end ltr" value="{{ $taskInfo->next_followup_date ?? '' }}">
            </div>
        </div>
        <div class="col-12">
            <label>
                <input type="checkbox" name="pinned" {{ !isset($task) || $task->pinned ? 'checked' : '' }}>
                <span>پین شدن تسک‌ها</span>
                <i data-tooltip="در صورتی که تسک پین شود الگوریتم های توزیع و تداخل پیگیری، تسک را نمی توانند از فرد بگیرد"
                    class="si-info text-secondary-70"></i>
            </label>
        </div>
    @endif

    <div class="col-12">
        <div class="line-separator empty first"></div>
    </div>

    @foreach($workflow->variables as $variable)
    <div class="col-12">
        @relativeInclude('variable-inputs.' . $variable->type->value)
    </div>
    @endforeach

    <div class="col-12 d-flex align-items-center pt-3">
        @if(isset($task) && isset($userHaveMinAccessSupervisor) && $userHaveMinAccessSupervisor)
        <span data-jsc="modal#action-modal" class="btn-danger"
            data-modal='{"action":"{{ safe_route('bpms.workflow.task.delete', $taskInfo->id) }}","method":"delete","backurl":"{{ safe_route('bpms.workflow.screen', $workflow->id) }}","header":"حذف تسک","message":"آیا قصد دارید این تسک را حذف کنید؟","btn":"حذف"}'>
            <i class="si-trash-r"></i>
            حذف تسک</span>
        @endif
        <button type="submit" class="btn-primary me-auto">
            <span>ذخیره</span><i class="si-arrow-left-r"></i>
        </button>
    </div>

</form>
