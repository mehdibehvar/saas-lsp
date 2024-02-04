<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <div class="title">{{ $notification->title }}</div>
                <div class="subtitle">{{ nice_date($notification->created_at) }}</div>
            </div>
            <div class="list-col">
                <div class="progress-section">
                    @if($notification->notifier_sent_count > 0)
                        <small class="subtitle">
                            <span class="fa-number me-auto">
                                ٪{{ round(($notification->notifier_sent_count * 100) / $notification->notifier_count, 1) }}
                            </span>
                        </small>
                        <div class="progress sm">
                            <div style="width: {{ ($notification->notifier_sent_count * 100) / $notification->notifier_count }}%"></div>
                        </div>
                        <small class="subtitle">
                            <span class="fa-number">{{ $notification->notifier_count }} از</span>
                        </small>
                    @else
                        <small class="subtitle">
                            <span class="fa-number me-auto">٪0</span>
                        </small>
                        <div class="progress sm">
                            <div style="width: 0%"></div>
                        </div>
                        <small class="subtitle">
                            <span class="fa-number">از {{ $notification->notifier_count }}</span>
                        </small>
                    @endif
                </div>
            </div>
        </div>
        <div class="list-col sm fs-14">{{ $notification->type->toPersian() }}</div>
        <div class="list-col sm fs-14 text-success">{{ $notification->success_count }}</div>
        <div class="list-col sm fs-14 text-danger">{{ $notification->failed_count }}</div>
        <div class="list-col sm fs-14">{{ nice_date($notification->last_try_time, '%d %B Y H:i:s') }}</div>
        <div class="d-flex align-items-center">
            <span data-jsc="footer.footinfo" class="row-icon btn-circle sm si-info"></span>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            {!! nl2br($notification->message) !!}
        </div>
    </div>
</div>
