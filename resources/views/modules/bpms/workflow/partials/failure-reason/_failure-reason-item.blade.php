<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col lg">
                    <span class="title fw-700">{{ $failureReason->reason }}</span>
                </div>
            </div>
            <span data-jsc="footer.edit-form" data-tooltip="ویرایش" class="row-icon btn-circle sm si-edit-3"></span>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ safe_route('bpms.failureReason.delete', ['workflow' => $workflow->id, 'failureReason' => $failureReason->id]) }}","header":"حذف دلیل شکست","message":"آیا قصد دارید این دلیل شکست را حذف کنید؟","btn":"حذف"}'></span>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش دلیل شکست</h4>
                @relativeInclude('_failure-reason-form', ['failureReason' => $failureReason])
            </div>
        </div>
    </div>
</div>
