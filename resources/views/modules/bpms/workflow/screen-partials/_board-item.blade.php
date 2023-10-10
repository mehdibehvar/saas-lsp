<div class="board-list-wrapper">
    <div class="board-list">
        <div class="board-list-header">
            <span class="title">{{ $state->name_fa }}</span>
            <span class="badge sm rounded badge-danger pt-2">{{ to_persian($state->tasks->count()) }}</span>
        </div>
        <div class="board-list-cards" id="state-{{ $state->id }}"  data-simplebar data-simplebar-direction='rtl'>
            @foreach($state->tasks as $task)
                @relativeInclude('_task-item')
            @endforeach
        </div>
    </div>
</div>
