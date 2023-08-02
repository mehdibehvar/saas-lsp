<div data-jsc="tabs-modal" class="row justify-content-between align-items-stretch">
    <div class="col-xxl-2-5 col-lg-4">
        @relativeInclude('_modal-sidebar')
        @if($nextTask)
            <div class="mt-4 mb-2 mb-xl-0 row">
                <div class="col-6">
                    <button type="button" class="btn sm border-0 w-100" data-jsc="ajax-request"
                            data-after-success="replace" data-target="#task-details"
                            data-ajax='{"route": "{{ route('bpms.workflow.getTaskModal', ['task' => $nextTask->id, 'workflow' => $workflow->id]) }}"}'>
                        <i class="si-chevron-right-r"></i>
                        <span>تسک بعدی</span>
                    </button>
                </div>
            </div>
        @endif
        <button class="reload-current-task d-none" data-jsc="ajax-request"
                data-after-success="replace" data-target="#task-details"
                data-ajax='{"route": "{{ route('bpms.workflow.getTaskModal', ['task' => $task->id, 'workflow' => $workflow->id]) }}"}'>بروزرسانی</button>
    </div>
    <div class="col-xxl-9-5 col-lg-8">
        <div class="pe-0 pe-lg-4 tab-contents">
            @relativeInclude('_modal-followups')
            @relativeInclude('_modal-refer')
            @relativeInclude('_modal-enrollments')
            @relativeInclude('_modal-coupons')
            @relativeInclude('_modal-notices')
            @relativeInclude('_modal-edit-task')
        </div>
    </div>
</div>

@include('Script::date-picker')
<script>
    function reloadCurrentTask()
    {
        $('.reload-current-task').trigger("click");
    }
</script>
