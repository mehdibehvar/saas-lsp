<div data-jsc="tabs-modal" data-simplebar data-simplebar-direction="rtl">
    <div class="row justify-content-between align-items-stretch">
        <div class="col-xxl-2-5 col-lg-4">
            <div class="position-sticky top-0">
                @relativeInclude('_sidebar')
                @if($nextTask)
                    <div class="mt-4 mb-2 mb-xl-0 row">
                        <div class="col-6">
                            <button type="button" class="btn sm b-0 w-100" data-jsc="ajax-request"
                                    data-after-success="closure" data-fn="afterLoadTaskModal"
                                    data-target="#task-details" data-before-send="taskModalLoading"
                                    data-ajax='{"route": "{{ safe_route('bpms.workflow.followup.modal', ['task' => $nextTask->id]) }}"}'>
                                <i class="si-chevron-right-r"></i>
                                <span>تسک بعدی</span>
                            </button>
                        </div>
                    </div>
                @endif
                <button class="reload-current-task d-none" data-jsc="ajax-request"
                        data-after-success="closure" data-fn="afterLoadTaskModal"
                        data-target="#task-details" data-before-send="taskModalLoading"
                        data-ajax='{"route": "{{ safe_route('bpms.workflow.followup.modal', ['task' => $task->id]) }}"}'>
                    بروزرسانی
                </button>
            </div>
        </div>
        <div class="col-xxl-9-5 col-lg-8">
            <div class="pe-0 pe-lg-4 tab-contents h-100">
                @relativeInclude('dossier._dossier')
                @relativeInclude('proforma-invoice._index')
                @relativeInclude('open-tasks._index')
                @relativeInclude('purchases-and-actions._index')
                @relativeInclude('notice._index')
                @relativeInclude('task-data._index')
                @relativeInclude('task-edit._index')
                <div class="tab-content received-sms-codes h-100" id="received-sms-codes">
                    <div class="d-flex h-100">
                        <span class="spinner lg m-auto text-center"></span>
                    </div>
                </div>
                @relativeInclude('coupon._index')
                @if(null !== $task->user)
                    @relativeInclude('user-edit._index')
                @endif
            </div>
        </div>
    </div>
</div>

