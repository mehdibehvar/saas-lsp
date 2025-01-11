<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <div class="title md">{{ $config->event_name_fa }}</div>
                <span class="subtitle">{{ $config->event_name_en }}</span>
            </div>
        </div>
        <div class="list-col md">{{ $config->title }}</div>
        <div class="list-col sm">{{ implode(', ', $config->channels) }}</div>
        <div class="list-col sm {{ $config->text_color }}">{{ $config->status }}</div>

        <div class="d-flex align-items-center">
            <a href="" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('core.eventNotifyConfig.delete', $config->id) }}","backurl":"{{ safe_route('core.eventNotifyConfig.list') }}","header":"حذف نوتیفیکیشن","message":"آیا قصد دارید این نوتیفیکیشن را حذف کنید؟","btn":"حذف"}'></a>
            <a href="{{ safe_route('core.eventNotifyConfig.edit', $config->id) }}"
               class="row-icon btn-circle sm si-edit-3"></a>
        </div>
    </div>
</div>
