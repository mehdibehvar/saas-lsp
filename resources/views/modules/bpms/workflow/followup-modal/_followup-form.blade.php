<form class="list-row-simple bg-secondary-7 m-0 user-file-form d-none"
      method="POST" action="{{ route('bpms.workflow.followup.store', $task->id) }}"
      data-jsc="ajax-form" {{--data-after-success="refresh"--}} data-after-success="closure" data-fn="reloadCurrentTask">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('bpms.workflow.screen', $workflow->id) }}">

    <div class="row">
        @if(count($workflow->states) < 7)
            <div class="workflow-states without-icon">
            @foreach($workflow->states as $state)
                <label style="--theme: {{ $state->payload['color'] ?? '#eaeaea' }}" class="overflow-hidden">
                    <span class="label-text">{{ $state->name_fa }}</span>
                    <input type="radio" name="state" class="{{ $state->position->isFinalFailed() ? 'final-failed' : '' }}"
                           value="{{ $state->id }}" {{ $task->state_id == $state->id ? 'checked' : '' }}>
                </label>
            @endforeach
            </div>
        @else
            <div class="col-lg-4 col-12">
                <div class="input-group">
                    <label for="">وضعیت</label>
                    <select name="state">
                        @foreach($workflow->states as $state)
                            <option class="{{ $state->position->isFinalFailed() ? 'final-failed' : '' }}" value="{{ $state->id }}"
                                {{ $task->state_id == $state->id ? 'selected' : '' }}>{{ $state->name_fa }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endif

        <div class="col-12">
            <div class="row">
                <div class="col-xxl-8 col-lg-6">
                    <textarea name="result" placeholder="نتیجه پیگیری ..."></textarea>
                </div>
                <div class="col-xxl-4 col-lg-6">
                    <div class="row">
                        <div class="col-sm-6 col-lg-12">
                            <div class="input-group">
                                <label for="">کانال پیگیری</label>
                                <select class="sm" name="channel">
                                    @foreach(\App\Core\BPMS\Enums\FollowupChannel::cases() as $case)
                                        <option value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-12">
                            <div class="input-group">
                                <label>اولویت</label>
                                <select name="priority" class="select2">
                                    @foreach(\App\Core\BPMS\Enums\TaskPriority::cases() as $case)
                                        <option {{ (!isset($task) && $case == \App\Core\BPMS\Enums\TaskPriority::Medium) || (isset($task) && $task->priority == $case) ? 'selected' : '' }}
                                                value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 pb-2">
                            <label class="fw-500 pb-2">احتمال پیگیری</label>
                            <div
                                class="d-flex justify-content-center justify-content-sm-end justify-content-xl-start gap-2 mb-4 mb-sm-0">
                                @foreach(\App\Core\BPMS\Enums\SuccessProbability::cases() as $case)
                                    <input type="radio" name="success_probability" class="radio-image"
                                           value="{{ $case->value }}" data-tooltip="{{ $case->toPersian() }}"
                                           style="background-image: url({{ $case->toImage() }}) !important;">
                                @endforeach
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <input type="text" name="next_followup_date" placeholder="تاریخ پیگیری بعدی"
                                   class="sm datepicker-end ltr {{ $task->state->position->isFinalFailed() ? 'd-none' : '' }}"/>
                            <select class="sm {{ !$task->state->position->isFinalFailed() ? 'd-none' : '' }}" name="failureReason">
                                <option value="" disabled selected>انتخاب دلیل شکست</option>
                                @foreach($workflow->failureReasons as $failureReason)
                                    <option {{ $task->failure_reason_id == $failureReason->id ? 'selected' : '' }}
                                            value="{{ $failureReason->id }}">{{ $failureReason->reason }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <button class="btn-success sm w-100">ثبت</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="row d-flex align-items-center">


            </div>
        </div>

    </div>
</form>
