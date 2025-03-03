<form class="list-row-simple bg-secondary-7 m-0 user-file-form"
      method="POST" action="{{ safe_route('bpms.workflow.followup.store', $task->id) }}"
      data-jsc="ajax-form" data-after-success="refresh" {{--data-after-success="closure" data-fn="reloadCurrentTask"--}}>
    @csrf

    <div class="row">
        @if(count($workflow->states) < 7)
            <div class="workflow-states without-icon responsive">
            @foreach($workflow->states as $state)
                <label style="--theme: {{ $state->payload['color'] ?? '#eaeaea' }}" class="overflow-hidden">
                    <span class="label-text">{{ $state->name_fa }}</span>
                    <input type="radio" name="state" {{ $task->state_id == $state->id ? 'checked' : '' }}
                           class="{{ $state->position->getJSActionClass() }}"
                           value="{{ $state->id }}">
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
                <div class="col-xxl-8 col-xl-5 col-lg-4 d-flex flex-column gap-1">
                    <textarea class="solid" name="result" rows="3" placeholder="نتیجه پیگیری ..." id="result-textarea"></textarea>
                    <div class="d-flex flex-wrap gap-1">
                        <button type="button" class="btn-white xs si-replay-r"
                                data-jsc="replace-value" data-target="#result-textarea"
                                data-value=""></button>
                        <button type="button" class="btn-white xs"
                                data-jsc="replace-value" data-target="#result-textarea"
                                data-value="تماس گرفتم، پاسخگو نبودند">عدم پاسخگویی</button>
                        <button type="button" class="btn-white xs"
                                data-jsc="replace-value" data-target="#result-textarea"
                                data-value="تماس گرفتم، خاموش بودند">خاموش بود</button>
                        <button type="button" class="btn-white xs"
                                data-jsc="replace-value" data-target="#result-textarea"
                                data-value="منصرف شدند">منصرف شدند</button>
                        <button type="button" class="btn-white xs"
                                data-jsc="replace-value" data-target="#result-textarea"
                                data-value="شرایط مناسب نبود، درخواست تماس در زمان دیگری داشتند">درخواست تماس در روز دیگر</button>
                    </div>
                    <div class="d-flex align-items-center row gy-half mt-2">
                        <input type="hidden" name="notice_channel" value="sms">
                        <div class="col-12">
                            <div class="input-group sm solid">
                                <label class="sm cursor-pointer hoverable">
                                    <input name="notice_toggle" type="checkbox" class="switch show-message-form">
                                    ارسال پیامک
                                </label>
                                <select name="predefined_message" id="predefined-message" class="select2" disabled="disabled"
                                        data-variables="{{ json_encode(['#full_name#' => $task->full_name ?? $task->user->full_name ?? '', '#product_name#' => $task->entity_title]) }}">
                                    <option value="">انتخاب پیام آماده</option>
                                    @foreach($predefinedMessages as $predefinedMessage)
                                        <option value="{{ $predefinedMessage['body'] }}">{{ $predefinedMessage['title'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 d-none">
                            <textarea class="solid sm" name="notice_content" id="notice-message"
                                      rows="5" placeholder="پیغام ..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-7 col-lg-8">
                    <div class="row g-half">
                        <div class="col-sm-6 col-lg-12">
                            <div class="input-group sm solid">
                                <label for="">کانال پیگیری</label>
                                <select class="select2 sm" name="channel">
                                    @foreach($followupChannels as $case)
                                        <option value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-12">
                            <div class="input-group sm solid">
                                <label>همکار</label>
                                <select data-ajax_url="{{ safe_route('bpms.workflow.task.available.owners', $workflow->id) }}"
                                        name="refer_to_id" class="select2-template" data-template="users"
                                        {{ !$canEditTask ? 'disable' : '' }}>
                                    @if(null !== $task->owner)
                                        <option value="{{ $task->owner->id }}">{{ $task->owner->full_name }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-12">
                            <div class="input-group sm solid">
                                <label>اولویت</label>
                                <select name="priority" class="select2">
                                    @foreach($taskPriority as $case)
                                        <option {{ (!isset($task) && $case->isMedium()) || (isset($task) && $task->priority == $case) ? 'selected' : '' }}
                                                value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group sm solid">
                                <label>احتمال موفقیت</label>
                                <div class="d-flex justify-content-center align-items-center gap-1">
                                    @foreach($successProbability as $case)
                                        <input type="radio" name="success_probability" class="radio-image sm"
                                               {{ $followupManager->lastFollowupTask?->success_probability == $case ? 'checked' : '' }}
                                               value="{{ $case->value }}" data-tooltip="{{ $case->toPersian() }}"
                                               style="background-image: url({{ $case->toImage() }}) !important;">
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <input type="text" name="next_followup_date" placeholder="تاریخ پیگیری بعدی"
                                   class="solid sm datepicker-end ltr {{ $task->state->position->isFinal() ? 'd-none' : '' }}"/>
                            <select class="sm solid {{ !$task->state->position->isFinalFailed() ? 'd-none' : '' }}" name="failureReason">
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

    </div>
</form>
