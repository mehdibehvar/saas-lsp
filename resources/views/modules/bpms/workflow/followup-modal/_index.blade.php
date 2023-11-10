<div data-jsc="tabs-modal" data-simplebar data-simplebar-direction="rtl">
    <div class="row justify-content-between align-items-stretch">
        <div class="col-xxl-2-5 col-lg-4">
            <div class="position-sticky top-0">
                @relativeInclude('sidebar')
                @if($nextTask)
                    <div class="mt-4 mb-2 mb-xl-0 row">
                        <div class="col-6">
                            <button type="button" class="btn sm b-0 w-100" data-jsc="ajax-request"
                                    data-after-success="replace" data-target="#task-details"
                                    data-ajax='{"route": "{{ route('bpms.workflow.followup.modal', ['task' => $nextTask->id]) }}"}'>
                                <i class="si-chevron-right-r"></i>
                                <span>تسک بعدی</span>
                            </button>
                        </div>
                    </div>
                @endif
                <button class="reload-current-task d-none" data-jsc="ajax-request"
                        data-after-success="replace" data-target="#task-details"
                        data-ajax='{"route": "{{ route('bpms.workflow.followup.modal', ['task' => $task->id]) }}"}'>
                    بروزرسانی
                </button>
            </div>
        </div>
        <div class="col-xxl-9-5 col-lg-8">
            <div class="pe-0 pe-lg-4 tab-contents">
                @relativeInclude('_followups')
                @relativeInclude('_open-tasks')
                @relativeInclude('_refer')
                @relativeInclude('_enrollments')
                @relativeInclude('_coupons')
                @relativeInclude('_notices')
                @relativeInclude('_task-data')
                @relativeInclude('_task-edit')
            </div>
        </div>
    </div>
</div>

@relativeInclude('_modal-scripts')
