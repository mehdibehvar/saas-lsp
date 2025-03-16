<div class="board-list-card task-item h-100
    {{ $task->is_delayed && !$task->state->position->isFinal() ? ' delayed ' : '' }}
    {{ $task->state->position->getUIClass() }}
    {{ $task->state->position->isFinal() ? ' collapsed' : '' }}"
    data-jsc="ajax-request" data-after-success="closure" data-fn="afterLoadTaskModal" data-target="#task-details"
    data-before-send="taskModalLoading"
    data-ajax='{"route": "{{ safe_route('bpms.workflow.followup.modal', ['task' => $task->id]) }}"}'>
    <div class="header">
        <div class="avatar-info lg">
            <img class="avatar"
                src="{{ $task?->user?->avatar_image['url'] ?? \App\Core\Media\Enums\MediaDefaultsEnum::USER->getViteUrl() }}"
                alt="{{ $task->username }}">
            @if ($task->user_id)
                <img src="{{ Vite::asset('resources/assets/img/icons/verify.svg') }}" class="info bg-transparent">
            @endif
        </div>
        <div class="text">
            <span class="title">{{ $task->username }}</span>
            <small class="subtitle sm">{{ strtok($task->entity_title, '(') }}</small>
        </div>
    </div>
    @if (isset($isSearchResult))
        <div class="header mt-2 gap-2">
            <div class="workflow-states without-icon sm">
                @if($task->owner)
                    <span style="--theme: rgb(221, 206, 176);">
                        <img class="avatar sm" src="{{ $task->owner->avatar_url }}" alt="{{ $task->owner->display_name }}">
                        <span>{{ $task->owner->display_name }}</span>
                    </span>
                @endif

                <span style="--theme: {{ $task->workflow->is_default ? 'var(--primary-20)' : 'var(--secondary-20)' }}">
                    {{ $task->workflow->name_fa }}
                </span>
                <span style="--theme: {{ $task->state->payload['color'] ?? '#eaeaea' }}">
                    {{ $task->state->name_fa }}
                </span>
            </div>
        </div>
    @endif

    <div class="content">
        @if (!empty($task->description))
            <p class="paragraph">{!! str_replace(PHP_EOL, '<br />', $task->description) !!}</p>
        @endif
        @if (!empty($task->mobile) || $task->source)
            <div class="sm ltr mb-1 d-flex align-items-center">
                @if (!empty($task->mobile))
                    <i class="si-copy-r cursor-pointer" style="vertical-align:middle" data-jsc="copy"
                        data-value="{{ $task->mobile }}"></i>
                    <span class="truncate text-secondary-50 fw-300 fs-13 ms-1">
                        <span>{{ $task->mobile }}</span>
                    </span>
                @endif
                @if ($task->source)
                    <span class="text-secondary-50 fw-300 fs-13 ms-auto">{{ $task->source->title }}</span>
                @endif
            </div>
        @endif
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="board-badge bg-secondary-7 text-secondary-85">
                <span class="d-flex align-items-center" data-tooltip="تعداد درخواست های کاربر">
                    <span class="text-secondary-70 fs-14"
                        style="margin-left: 2px;margin-top: 2px">{{ $task->requests_count }}</span>
                    <i class="si-user-arrow-bl-r fs-14"></i>
                </span>
                <span class="d-flex align-items-center pe-1" data-tooltip="تعداد پیگیری">
                    <span class="text-secondary-70 fs-14"
                        style="margin-left: 2px;margin-top: 2px">{{ $task->followups_count }}</span>
                    <i class="si-call-calling-r fs-14"></i>
                </span>
                @if (null !== $task->current_success_probability)
                    <img src="{{ $task->current_success_probability->toImage()->getViteUrl() }}" class="me-2"
                        data-tooltip="احتمال تبدیل: {{ $task->current_success_probability->toPersian() }}">
                @endif
            </div>
            <div class="board-badge {{ $task->priority->bgColor() . ' ' . $task->priority->textColor() }}">
                @if ($task->priority->isEmergency())
                    <img src="{{ Vite::image('gifts/emergency.gif') }}" alt="emergency">
                @endif
                {{ $task->priority->toPersian() }}
                @if ($task->entity && $task->entity->price)
                    <span class="pe-1">{{ summary_nice_price($task->entity->price) }}</span>
                @endif
            </div>
        </div>
    </div>
    <small class="footer subtitle sm">
        @if ($task->owner)
            <span class="position-relative">
                @if ($task->pinned)
                    <img src="{{ Vite::image('icons/pin.svg') }}" alt="Pinned" class="position-relative"
                        style="width: 12px;margin-bottom: -8px;margin-left: -8px;z-index: 999;">
                @endif
                <img class="avatar xs ms-1" src="{{ $task->owner->avatar_url }}"
                    alt="{{ $task->owner->display_name }}">
                <span>{{ $task->owner->display_name }}</span>
            </span>
        @else
            <span>بدون پیگیری کننده</span>
        @endif
        <div class="subtitle sm me-auto">
            @if ($task->state->position->isFinal())
                <span
                    data-tooltip="{{ $task->last_followup_date ? nice_remaining_time($task->last_followup_date) : '' }}">
                    {{ $task->last_followup_date ? nice_date($task->last_followup_date, '%d %B Y H:i') : '' }}
                </span>
            @else
                <span class="{{ $task->is_delayed ? 'text-danger' : '' }}"
                    data-tooltip="{{ $task->next_followup_date ? nice_date($task->next_followup_date, '%d %B Y H:i') : '' }}">
                    {{ $task->next_followup_date ? nice_remaining_time($task->next_followup_date) : '' }}
                </span>
            @endif
        </div>
    </small>
    <div class="board-btn square dropdown left">
        <i class="si-copy-r"></i>
        <div class="menu" style="width: 250px">
            <div class="sm ltr">
                <i class="si-copy-r cursor-pointer" data-jsc="copy" data-value="{{ $task->id }}"></i>
                <span class="truncate">
                    <span>Task id:</span>
                    <span>{{ $task->id }}</span>
                </span>
            </div>
            @if ($task->user_id)
                <div class="sm ltr">
                    <i class="si-copy-r cursor-pointer" data-jsc="copy" data-value="{{ $task->user_id }}"></i>
                    <span class="truncate">
                        <span>User id:</span>
                        <span>{{ $task->user_id }}</span>
                    </span>
                </div>
            @endif
            @if ($task->mobile)
                <div class="sm ltr">
                    <i class="si-copy-r cursor-pointer" data-jsc="copy" data-value="{{ $task->mobile }}"></i>
                    <span class="truncate">{{ to_persian($task->mobile) }}</span>
                </div>
            @endif
            @if ($task->email)
                <div class="sm ltr">
                    <i class="si-copy-r cursor-pointer" data-jsc="copy" data-value="{{ $task->email }}"></i>
                    <span class="truncate">{{ $task->email }}</span>
                </div>
            @endif
        </div>
    </div>
</div>
