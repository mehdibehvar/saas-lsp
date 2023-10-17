<div class="board-list">
    <div class="board-list-header">
        <span class="title">{{ $separatedTask->title }}</span>
        <span class="t-subtitle text-primary-30 ps-2">
            {{ to_persian($separatedTask->count) }}
        </span>
    </div>
    <div class="board-list-cards" id="state-{{ $separatedTask->uniqueKey }}" data-simplebar data-simplebar-direction='rtl'>
        @foreach($separatedTask->tasks as $task)
            @relativeInclude('_task-item')
        @endforeach
    </div>
</div>
