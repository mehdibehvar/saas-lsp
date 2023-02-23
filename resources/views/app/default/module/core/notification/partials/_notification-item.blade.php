<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="scrollable">
                <div class="list-col full">
                    <div class="title md" title="{{ $notificationTemplate->event->name_en }}">{{ $notificationTemplate->event->name_fa }}</div>
                    <span class="subtitle">{{ $notificationTemplate->event->name_en }}</span>
                </div>
            </div>
            <div class="list-col md">{{ $notificationTemplate->title }}</div>
            <div class="list-col">{{ implode(', ', $notificationTemplate->channels) }}</div>
            <div
                class="list-col {{ $notificationTemplate->is_active ? 'text-success' : 'text-danger' }}">{{ $notificationTemplate->is_active ? 'فعال' : 'غیرفعال' }}</div>
            <div class="d-flex align-items-center">
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('core.notificationTemplate.delete', $notificationTemplate->id) }}","backurl":"{{ route('core.notificationTemplate.list') }}","header":"حذف اطلاعیه","message":"آیا قصد دارید این اطلاعیه را حذف کنید؟","btn":"حذف"}'></a>
                <a href="{{ route('core.notificationTemplate.edit', $notificationTemplate->id) }}"
                   class="row-icon btn-circle sm si-edit-3"></a>
            </div>
        </div>
    </div>
</div>
