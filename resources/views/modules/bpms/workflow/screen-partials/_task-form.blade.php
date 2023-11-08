<form class="content row" method="post" data-jsc="ajax-form" enctype="multipart/form-data"
      action="{{ isset($task) ? route('bpms.workflow.task.update', ['task' => $task->id, 'workflow' => $workflow->id]) : route('bpms.workflow.task.store', ['workflow' => $workflow->id]) }}"
      data-after-success="{{ $afterSuccess ?? 'refresh' }}" {{ $actionData ?? '' }}>
    @csrf

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>کاربر</label>
            <select name="user" class="user" data-jsc="ajax-request-onChange"
                    data-after-success="replace" data-target=".task-form-wrapper"
                    data-ajax_request='{"route":"{{ route('bpms.workflow.task.updateForm', $workflow->id) }}"}'>
                @if(isset($task) && $task->user_id)
                    <option value="{{ $task->user_id }}">{{ $task->user->display_name }}</option>
                @elseif(isset($user) && $user->id)
                    <option value="{{ $user->id }}">{{ $user->display_name }}</option>
                @endif
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام</label>
            <input type="text" name="full_name" value="{{ $user->display_name ?? ($task->username ?? '') }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>موبایل</label>
            <input type="text" class="ltr" name="mobile" value="{{ $user->mobile ?? ($task->mobile ?? '') }}">
        </div>
    </div>
    @if(setting('crm_has_email_field', false))
        <div class="col-lg-4 col-12">
            <div class="input-group">
                <label>ایمیل</label>
                <input type="text" class="ltr" name="email" value="{{ $user->email ?? ($task->email ?? '') }}">
            </div>
        </div>
    @endif

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>انتخاب محصول</label>
            <select name="related_to" class="related_to" required>
                @if(isset($task) && $task->entity)
                    <option value="{{ $task->entity->getMorphClass().'-'.$task->entity->id }}"
                    >{{ $task->entity->title ?? $task->entity->name_fa ?? $task->entity->title_fa }}</option>
                @endif
            </select>
            <input type="hidden" name="entity_type" value="{{ isset($task) ? $task->entity_type : '' }}">
            <input type="hidden" name="entity_id" value="{{ isset($task) ? $task->entity_id : '' }}">
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>مسئول پیگیری</label>
            <select name="owner" class="owner">
                @if(isset($task) && !empty($task->owner))
                    <option value="{{ $task->owner_id }}">{{ $task->owner->display_name }}</option>
                @elseif(isset($currentUser))
                    <option value="{{ $currentUser->id }}">{{ $currentUser->display_name }}</option>
                @endif
            </select>
        </div>
    </div>

    <div class="col-12">
        <div class="col-12">
            <p>توضیحات</p>
            <textarea name="description" rows="2" style="height: auto"
                      class="">{!! $task->description ?? '' !!}</textarea>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>وضعیت</label>
            <select name="state" class="select2">
                @foreach($workflow->states as $state)
                    <option {{ isset($task) && $task->state_id == $state->id ? 'selected' : '' }}
                            value="{{ $state->id }}">{{ $state->name_fa }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>اولویت</label>
            <select name="priority" class="select2">
                @foreach(\App\Core\BPMS\Enums\TaskPriority::cases() as $case)
                    <option
                        {{ (!isset($task) && $case == \App\Core\BPMS\Enums\TaskPriority::Medium) || (isset($task) && $task->priority == $case) ? 'selected' : '' }}
                        value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>زمان پیگیری</label>
            <input type="text" name="next_followup_date" class="datepicker-middle ltr"
                   value="{{ isset($task->next_followup_date) ? $task->next_followup_date->format('Y-m-d H:i:s') : now()->addHour()->format('Y-m-d H:i:s') }}"
                   autocomplete="off">
        </div>
    </div>

    <div class="col-12">
        <div class="line-separator first p-0 mt-0"></div>
    </div>

    @foreach($workflow->variables as $variable)
        @relativeInclude('variable-inputs.'.$variable->type->value)
    @endforeach

    <div class="col-12 me-auto d-flex align-items-center">
        @if(isset($task) && isset($userHaveMinAccessSupervisor) && $userHaveMinAccessSupervisor)
            <span data-jsc="modal#action-modal" class="text-danger cursor-pointer fs-14"
                  data-modal='{"action":"{{ route('bpms.workflow.task.delete', $task->id) }}","method":"delete","backurl":"{{ route('bpms.workflow.screen', $workflow->id) }}","header":"حذف تسک","message":"آیا قصد دارید این تسک را حذف کنید؟","btn":"حذف"}'>حذف تسک</span>
        @endif
        <button type="submit" class="btn-primary px-5 me-auto">
            <span>ذخیره</span><i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>

<script>
    $(document).ready(function () {
        $('select.user').select2({
            ajax: {
                url: '/api/v1/users',
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.id,
                            text: item.display_name,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });

        $('select.owner').select2({
            ajax: {
                url: '{{ route('bpms.workflow.task.available.owners', $workflow->id) }}',
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.id,
                            text: item.display_name,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });

        $('select.related_to').select2({
            ajax: {
                url: '{{ route('getAvailableForPurchase') }}',
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.table + '-' + item.id,
                            text: item.table_fa + ' > ' + item.title,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });
    });
</script>
