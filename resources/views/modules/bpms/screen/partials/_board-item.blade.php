<div class="board-list">
    <div class="board-list-header">
        <span class="title">
            <span>{{ $separatedTask->title }}</span>
            <span class="t-subtitle text-primary-30 me-1 ps-2" style="font-size: 12px!important">
                ({{ summary_nice_price($separatedTask->totalProductPrice) }})
            </span>
        </span>
        <div class="inline text">
            <span class="t-subtitle text-primary-30 ps-2">
                {{ $separatedTask->totalCount }}
            </span>
        </div>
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
