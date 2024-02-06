<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <div class="title">{{ $notification->title }}</div>
                <div class="subtitle">
                    <span class="text-secondary-50">ارسال شده در</span>
                    <span>{{ nice_date($notification->created_at) }}</span>
                </div>
                <div class="progress-section">
                    <small class="subtitle d-flex align-items-center">
                        <span class="fa-number ms-auto">{{ $notification->notifiers_count }} از</span>
                        <span class="fa-number">٪{{ $notification->percentage_notification_sent }}</span>
                    </small>
                    <div class="progress sm">
                        <div style="width: {{ $notification->percentage_notification_sent }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="list-col sm fs-14">{{ $notification->type->toPersian() }}</div>
        <div class="list-col sm fs-14">{{ $notification->status }}</div>
        <div class="list-col sm fs-14 text-success">{{ $notification->success_count }}</div>
        <div class="list-col sm fs-14 text-danger">{{ $notification->failed_count }}</div>
        <div class="list-col sm fs-14">{{ $notification->last_sent_notifier }}</div>
        <div class="d-flex align-items-center">
            <span data-jsc="footer.footinfo" class="row-icon btn-circle sm si-info"></span>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">{!! nl2br($notification->message) !!}</div>
    </div>
</div>
