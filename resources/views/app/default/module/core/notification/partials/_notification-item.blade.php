<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <div class="title md" title="{{ $notificationTemplate->name_en }}">{{ $notificationTemplate->name_fa }}</div>
                <span class="subtitle">{{ $notificationTemplate->event }}</span>
            </div>
            <div class="list-col md">{{ $notificationTemplate->title }}</div>
            <div class="list-col sm">{{ implode(', ', $notificationTemplate->channels) }}</div>
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('core.notificationTemplate.delete', $notificationTemplate->id) }}","backurl":"{{ route('core.notificationTemplate.list', $gift->id) }}","header":"حذف اطلاعیه","message":"آیا قصد دارید این اطلاعیه را حذف کنید؟","btn":"حذف"}'></a>
                <a href="{{ route('core.notificationTemplate.edit', $notificationTemplate->id) }}"
                   class="row-icon btn-circle sm si-edit-3"></a>
            </div>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3 ltr">
            @if($notificationTemplate->content_sms)
                <p>Content sms: {{ json_encode($notificationTemplate->content_sms) }}</p>
            @endif
            @if($notificationTemplate->content_email)
                <p>Content email: {{ json_encode($notificationTemplate->content_email) }}</p>
            @endif
            @if($notificationTemplate->content_app)
                <p>Content app: {{ json_encode($notificationTemplate->content_app) }}</p>
            @endif
        </div>
    </div>
</div>
