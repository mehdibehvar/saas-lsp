<div class="board-list">
    <div class="board-list-header">
        <span class="title">{{ $separatedTask->title }}</span>
        <span class="t-subtitle text-primary-30 ps-2">
            {{ $separatedTask->totalCount }}
        </span>
    </div>
    <div class="board-list-cards" id="state-{{ $separatedTask->uniqueKey }}"
         data-jsc="ajax-infinite-scroll" data-method="get" data-after-success="append"
         data-target="#state-{{ $separatedTask->uniqueKey }} .simplebar-content"
         data-ajax='{"route": "{{ $separatedTask->route }}"}' data-page="2"
         data-simplebar data-simplebar-direction='rtl'>
        @foreach($separatedTask->tasks as $task)
            @include('modules.bpms.components._task-item')
        @endforeach
    </div>
</div>
