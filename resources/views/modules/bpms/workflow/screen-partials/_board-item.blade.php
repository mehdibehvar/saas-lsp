<div class="board-list">
    <div class="board-list-header">
        <span class="title">{{ $state->name_fa }}</span>
        <span class="t-subtitle text-primary-30 ps-2">
            {{ to_persian($tasks->where('state_id', $state->id)->count()) }}
        </span>
    </div>
    <div class="board-list-cards" id="state-{{ $state->id }}" data-simplebar data-simplebar-direction='rtl'>
        @if($state->position->isFinal())
            @foreach($tasks->where('state_id', $state->id)->sortByDesc('last_followup_date') as $task)
                @relativeInclude('_task-item')
            @endforeach
        @else
            @foreach($tasks->where('state_id', $state->id) as $task)
                @relativeInclude('_task-item')
            @endforeach
        @endif
    </div>
</div>
