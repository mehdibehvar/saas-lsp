<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">

            <div class="scrollable">
                <div class="list-col full">
                    <div class="title md" title="{{ $notificationMessage->event->name_en }}">{{ $notificationMessage->event->name_fa }}</div>
                    <span class="subtitle">{{ $notificationMessage->event->name_en }}</span>
                </div>
            </div>

            <div class="list-col md">{{ $notificationMessage->title }}</div>
            <div class="list-col">{{ implode(', ', $notificationMessage->channels) }}</div>
            <div class="list-col {{ $notificationMessage->is_active ? 'text-success' : 'text-danger' }}">
                {{ $notificationMessage->is_active ? 'فعال' : 'غیرفعال' }}
            </div>

            <div class="d-flex align-items-center">
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('core.notificationMessage.delete', $notificationMessage->id) }}","backurl":"{{ route('core.notificationMessage.list') }}","header":"حذف نوتیفیکیشن","message":"آیا قصد دارید این نوتیفیکیشن را حذف کنید؟","btn":"حذف"}'></a>
                <a href="{{ route('core.notificationMessage.edit', $notificationMessage->id) }}"
                   class="row-icon btn-circle sm si-edit-3"></a>
            </div>

        </div>
    </div>
</div>
