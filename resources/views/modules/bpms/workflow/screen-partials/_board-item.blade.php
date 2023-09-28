<div class="board-list-wrapper">
    <div class="board-list">
        <div class="board-list-header">
            <textarea class="editable" pellcheck="false" maxlength="512">{{ $state->name_fa }}</textarea>
        </div>
        <div class="board-list-cards" id="state-{{ $state->id }}"  data-simplebar data-simplebar-direction='rtl'>
            @foreach($state->tasks as $task)
                @relativeInclude('_task-item')
            @endforeach
        </div>
        <div class="board-list-footer">
            <div class="flex-grow-1 justify-content-start">
                {{--<i class="si-plus-r lg"></i>
                <span class="title">افزودن تسک جدید</span>--}}
            </div>
            <div class="board-btn square">
                <i class="si-border-common-r"></i>
            </div>
        </div>
    </div>
</div>
