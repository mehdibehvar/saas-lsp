<div class="board-list-card task-item {{ $task->state->position->getClass() }}" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details"
     data-ajax='{"route": "{{ route('bpms.workflow.followup.modal', ['task' => $task->id]) }}"}'>
    <div class="header">
        <div class="avatar-info lg">
            <img class="avatar"
                 src="{{ $task->user->avatar_url ?? asset('img/gravatar.jpeg') }}" alt="{{ $task->username }}">
            @if($task->user_id)
                <img src="{{ asset('img/icons/verify.svg') }}" class="info bg-transparent">
            @endif
        </div>
        <div class="text">
            <span class="title">{{ $task->username }}</span>
            <small class="subtitle sm">{{ strtok($task->getEntityTitle(), '(') }}</small>
        </div>
    </div>
    @if(isset($search))
        <div class="header mt-2 gap-2">
            <div class="board-badge bg-primary">پیگیری فروش</div>
            <div class="board-badge bg-secondary-70">سبد رها شده</div>
        </div>
        @endif

    <div class="content">
        <p class="paragraph">{!! $task->description ?? '' !!}</p>
        <div class="d-flex align-items-center justify-content-end gap-2">
            <div class="board-badge bg-secondary-7 text-secondary-85">
                <span class="pe-1 text-secondary-70">{{ to_persian($task->followups_count) }}</span>
                <i class="si-call-calling-r"></i>
            </div>
            <small class="board-badge {{ $task->priority->bgColor().' '.$task->priority->textColor() }}">
                {{ $task->priority->toPersian() }}
            </small>
            @if($withStateBadge)
                <small class="board-badge {{ $task->state->position->bgColor() }}">
                    {{ $task->state->name_fa }}
                </small>
            @endif
        </div>
    </div>
    <small class="footer subtitle sm">
        @if($task->owner)
            <img class="avatar xs" src="{{ $task->owner->avatar_url }}" alt="{{ $task->owner->display_name }}">
            <span>{{ $task->owner->display_name }}</span>
        @endif
        <div class="subtitle sm me-auto">
            <span class="{{ $task->next_followup_date && $task->next_followup_date < now() ? 'text-danger' : '' }}">
                {{ $task->next_followup_date ? nice_remaining_time($task->next_followup_date) : '' }}
            </span>
        </div>
    </small>
    <div class="board-btn square dropdown left">
        <i class="si-copy-r"></i>
        <div class="menu" style="width: 250px">
            @if($task->id)
                <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>{{ $task->id }}</span>
                    </span>
                    <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="{{ $task->id }}"></i>
                </div>
            @endif
            @if($task->mobile)
                <div class="sm ltr">
                    <span class="truncate">{{ to_persian($task->mobile) }}</span>
                    <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="{{ $task->mobile }}"></i>
                </div>
            @endif
            @if($task->email)
                <div class="sm ltr">
                    <span class="truncate">{{ $task->email }}</span>
                    <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="{{ $task->email }}"></i>
                </div>
            @endif
        </div>
    </div>
</div>
