<div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace"
     data-target="#task-details" data-ajax='{"route": "{{ route('bpms.workflow.getTaskModal', ['task' => $task->id, 'workflow' => $workflow->id]) }}"}'>
    <div class="title">
        <img class="avatar"
             src="{{ $task->user ? $task->user->avatar : ($task->email ? \Creativeorange\Gravatar\Facades\Gravatar::get($task->email) : asset('img/gravatar.jpeg')) }}"
             alt="{{ $task->full_name }}">{{ $task->full_name }}</div>
    <div class="content">
        <small class="subtitle">{{ $task->getEntityTitle() }}</small>
        <p class="paragraph">{{ $task->description ?? '' }}</p>
        <small class="subtitle fw-600">
            <i class="si-note-text-r"></i>
            <span>{{ $task->followups->count() }}</span>
            <span>پیگیری</span>
            <small class="board-badge bg-{{ $task->priority->toClass() }}">{{ $task->priority->toPersian() }}</small>
        </small>
    </div>
    <small class="subtitle">
        <img class="avatar xs" src="{{ $task->owner->avatar }}" alt="{{ $task->owner->display_name }}">
        <span>{{ $task->owner->display_name }}</span>
        <div class="subtitle sm me-auto">
            @if($task->next_followup_date > now())
                <span>{{ $task->next_followup_date->diffInMinutes(now()) }} دقیقه دیگر</span>
            @else
                <span class="text-danger">{{ $task->next_followup_date->diffInMinutes(now()) }} دقیقه پیش</span>
            @endif
        </div>
    </small>
    <div class="board-btn square dropdown left">
        <i class="si-copy-r"></i>
        <div class="menu" style="width: 250px">
            <div class="sm ltr">
                <span class="truncate fa-number">{{ $task->mobile }}</span>
                <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="{{ $task->mobile }}"></i>
            </div>
            <div class="sm ltr">
                <span class="truncate">{{ $task->email }}</span>
                <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="{{ $task->email }}"></i>
            </div>
        </div>
    </div>
</div>
