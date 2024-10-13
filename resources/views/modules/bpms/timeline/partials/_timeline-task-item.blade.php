@php($isMinimal = isset($mode) && $mode == 'minimal')
<div
    class="board-list-card task-item mt-4 {{ $task->is_delayed && !$task->state->position->isFinal() ? 'delayed' : '' }} {{ $isMinimal ? 'collapsed op-70 hover-op-1' : '' }}"
    data-jsc="ajax-request" data-after-success="closure"
    data-fn="afterLoadTaskModal" data-target="#task-details"
    data-before-send="taskModalLoading"
    data-ajax='{"route": "{{ safe_route('bpms.workflow.followup.modal', ['task' => $task->id]) }}"}'>
    <div class="header {{ $isMinimal ? 'ps-2' : 'padding-s' }}">
        <div class="avatar-info xl">
            <img class="avatar"
                 src="{{ $task->user?->avatar_image_url ?? get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::AVATAR) }}"
                 alt="{{ $task->username }}">
            @if($task->user_id)
                <img src="{{ Vite::asset('resources/assets/img/icons/verify.svg') }}" class="info bg-transparent">
            @endif
        </div>
        <div class="d-flex flex-column gap-3 py-2">
            <span class="title md fw-700 lh-1">{{ $task->username }}</span>
            <small class="subtitle lh-1">{{ $task->entity_title }}</small>
        </div>
        <div class="board-badge md bg-secondary-7 text-secondary-85 me-auto">
            <span class="pe-1 text-secondary-70 fa-number">{{ $task->followups_count }}</span>
            <i class="si-call-calling-r"></i>
        </div>
        <small class="board-badge md {{ $task->priority->bgColor().' '.$task->priority->textColor() }}">
            {{ $task->priority->toPersian() }}
        </small>
        @if($task->next_followup_date)
            <span class="board-badge md {{ $task->is_delayed ? 'bg-danger-7 text-danger-85' : 'bg-primary-7 text-primary-85' }}"
                  data-tooltip="{{ nice_date($task->next_followup_date, '%d %B Y H:i') }}">
                {{ nice_remaining_time($task->next_followup_date) }}
            </span>
        @else
            <span class="board-badge md bg-danger-7 text-danger-85">بدون تاریخ پیگیری</span>
        @endif

        @if($isMinimal)
            <button class="sm btn-circle si-chevron-down-r btn-light-secondary transition"
                    onclick="event.stopPropagation();$(this).toggleClass('rotate-180');$(this).closest('.board-list-card').toggleClass('collapsed op-70')"></button>
        @endif
    </div>
    <div class="content">
        <div class="padding row flex-row">
            <div class="col-lg-6">
                @if($task->description)
                    <p class="paragraph md pt-3">{!! str_replace(PHP_EOL, '<br />', $task->description) !!}</p>
                @endif
            </div>
            @if(!$task->workflow->primaryVariable->isEmpty())
                <div class="col-lg-6 d-flex flex-column bg-secondary-3 border-radius-base padding">
                    @foreach($task->workflow->primaryVariable as $variable)
                        <span class="paragraph md fw-70">
                            <span class="text-secondary">{{ $variable->name_fa }}:</span>
                            <span class="fa-number">{{ $task->getVariableValue($variable) }}</span>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <div class="footer">
        <div class="row align-items-center padding">
            <div class="col-lg-6">
                <div class="workflow-states without-icon">
                    @if($task->owner)
                        <span style="--theme: var(--primary-20)" data-tooltip="{{ $task->owner->display_name }}">
                            <img class="avatar" src="{{ $task->owner->avatar_image_url }}"
                                 alt="{{ $task->owner->display_name }}">
                        </span>
                    @endif
                    <span style="--theme: var(--secondary-20)">{{ $task->workflow->name_fa }}</span>
                    <span style="--theme: {{ $task->state->payload['color'] ?? 'rgb(233, 233, 233)' }}">
                        {{ $task->state->name_fa }}
                    </span>
                </div>
            </div>
            <div class="col-lg-6 d-flex justify-content-end">
                @if($task->email)
                    <div data-jsc="copy" data-value="{{ $task->email }}"
                         class="board-badge md bg-secondary-7 text-secondary-70 me-auto">
                        {{ $task->email }}
                        <i class="si-email-r"></i>
                    </div>
                @endif
                @if($task->mobile)
                    <div data-jsc="copy" data-value="{{ $task->mobile }}"
                         class="board-badge md bg-secondary-7 text-secondary-70 me-3">
                        <span class="fa-number">{{ $task->mobile }}</span>
                        <i class="si-smartphone-r"></i>
                    </div>
                @endif
                @if($task->user_id)
                    <div data-jsc="copy" data-value="{{ $task->user_id }}"
                         class="board-badge md bg-secondary-7 text-secondary-70 me-3">
                        <span class="fa-number">{{ $task->user_id }}</span>
                        <i class="si-user-r"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
