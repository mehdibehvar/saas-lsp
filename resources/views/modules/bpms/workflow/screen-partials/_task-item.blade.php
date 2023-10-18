<div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details"
     data-ajax='{"route": "{{ route('bpms.workflow.followup.modal', ['task' => $task->id]) }}"}'>
    <div class="title">
        <img class="avatar"
             src="{{ $task->user ? $task->user->avatar_url : (($task->email and is_valid_email($task->email)) ? \Creativeorange\Gravatar\Facades\Gravatar::get($task->email) : asset('img/gravatar.jpeg')) }}"
             alt="{{ $task->username }}">
        <span>{{ $task->username }}</span>
        @if($task->user_id)
            <i class="si-user-check text-primary-85 me-auto"></i>
        @endif
    </div>
    <div class="content">
        <small class="subtitle">{{ $task->getEntityTitle() }}</small>
        <p class="paragraph">{!! $task->description ?? '' !!}</p>
        <small class="subtitle fw-600">
            <div class="me-auto">
                <div class="board-badge ps-1 fs-13 m-0">
                    <span class="pe-1 text-secondary-70 fa-number">{{ $task->followups_count }}</span>
                    <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                </div>
                <small class="board-badge bg-{{ $task->priority->toClass() }}">
                    {{ $task->priority->toPersian() }}
                </small>
                @isset($withStateBadge)
                    <small class="board-badge {{ $task->state->position->bgColor() }}">
                        {{ $task->state->name_fa }}
                    </small>
                @endisset
            </div>
        </small>
    </div>
    <small class="subtitle">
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
                    <span class="truncate fa-number">{{ $task->mobile }}</span>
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
