<div class="board-list">
    <div class="board-list-header">
        <span class="title">{{ $workflow->mergedFinalStatesTitle() }}</span>
        <span class="t-subtitle text-primary-30 ps-2">
            {{ to_persian($tasks->whereIn('state_id', $workflow->finalStatesId())->count()) }}
        </span>
    </div>
    <div class="board-list-cards" id="state-{{ $workflow->mergedFinalStatesId() }}"
         data-simplebar data-simplebar-direction='rtl'>
        @foreach($tasks->whereIn('state_id', $workflow->finalStatesId())->sortByDesc('last_followup_date') as $task)
            @relativeInclude('_task-item', ['withStateBadge' => true])
        @endforeach
    </div>
</div>
