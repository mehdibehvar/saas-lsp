<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col lg">
                    <div class="d-flex">
                        <span class="text-primary ms-2">{{ implode(', ', $eventNotifyConfig->channels->pluck('channel')->toArray()) }}:</span>
                        <span>{{ $eventNotifyConfig->title }}</span>
                    </div>
                </div>
            </div>

            <div class="list-col sm {{ $eventNotifyConfig->is_active ? 'text-success' : 'text-danger' }}">
                {{ $eventNotifyConfig->is_active ? 'فعال' : 'غیرفعال' }}
            </div>

            <span data-jsc="footer.edit-notification" class="row-icon btn-circle sm si-edit-3"></span>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('core.eventNotifyConfig.delete', $eventNotifyConfig->id) }}","backurl":"{{ safe_route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states']) }}","header":"حذف نوتیفیکیشن","message":"آیا قصد دارید این نوتیفیکیشن را حذف کنید؟","btn":"حذف"}'></a>
        </div>

        <div class="footer edit-notification">
            <div class="mt-3">
                <h4>ویرایش اطلاعیه</h4>
                @relativeInclude('_notification-form', ['backUrl' => safe_route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states'])])
            </div>
        </div>

    </div>
</div>
