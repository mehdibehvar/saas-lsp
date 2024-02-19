<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <div class="title">{{ $notification->title }}</div>
                <div class="subtitle" data-tooltip="نام:  {{ $massNotification->creator->display_name ?? '' }} \
                  ایمیل:{{ $massNotification->creator->email ?? '' }} \
                  شماره تماس: {{ $massNotification->creator->mobile ?? '' }}">
                    <span class="text-secondary-50">ایجاد شده در</span>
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
        <div class="list-col sm fs-14">{{ $notification->channels }}</div>
        <div class="list-col sm fs-14">{{ $notification->status->toPersian() }}</div>
        <div class="list-col sm fs-14 text-success">{{ $notification->success_count }}</div>
        <div class="list-col sm fs-14 text-danger">{{ $notification->failed_count }}</div>
        <div class="list-col sm fs-14">{{ $notification->last_sent_notifier }}</div>
        <div class="d-flex align-items-center">
            @if($notification->status->isEditable())
                <span data-jsc="ajax-request" data-method="GET"
                      data-after-success="closure" data-fn="showMassEditForm"
                      data-target="#notification-edit-{{ $massNotification->id }}"
                      data-ajax='{"route": "{{ route('core.mass-notifications.edit', $massNotification->id) }}"}'
                      class="row-icon btn-circle sm si-edit-3"></span>
            @endif
            <span data-jsc="footer.footinfo" class="row-icon btn-circle sm si-info"></span>
        </div>
    </div>
    <div class="footer footinfo gap-0">
        <div class="list-row mt-3 head">
            <div class="content align-items-center">
                <div class="scrollable py-0">
                    <div class="list-col">محتوا</div>
                </div>
                <div class="list-col sm fs-14">نحوه ارسال</div>
                <div class="list-col sm fs-14">ارسال های موفق</div>
                <div class="list-col sm fs-14">ارسال های ناموفق</div>
                <div class="list-col sm fs-14">تاریخ ارسال</div>
            </div>
        </div>
        @foreach($notification->items as $item)
            <div class="list-row">
                <div class="content align-items-center">
                    <div class="scrollable">
                        <div class="list-col full">{!! nl2br($item->message) !!}</div>
                    </div>
                    <div class="list-col sm">{{ $item->channel->toPersian() }}</div>
                    <div class="list-col sm fs-14 text-success">{{ $item->success_count }}</div>
                    <div class="list-col sm fs-14 text-danger">{{ $item->failed_count }}</div>
                    <div class="list-col sm">{{ $item->sent_at }}</div>
                </div>
            </div>
        @endforeach
    </div>
    @if($notification->status->isEditable())
        <div id="notification-edit-{{ $massNotification->id }}" class="footer edit gap-0"></div>
    @endif
</div>
