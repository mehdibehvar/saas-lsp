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
            </div>
            <div class="list-col sm">
                <div class="progress-section">
                    <div class="header">
                        <small class="subtitle">{{ to_persian($notification->notifiers_count) }} از</small>
                        <small class="subtitle">٪{{ to_persian($notification->percentage_notification_sent) }}</small>
                    </div>
                    <div class="progress sm">
                        <div style="width: {{ $notification->percentage_notification_sent }}%"></div>
                    </div>
                </div>
            </div>
            <div class="list-col sm text-center align-items-center">
                <small class="subtitle">{{ $notification->channels }}</small>
            </div>
            <div class="list-col sm text-center align-items-center">
                <small class="subtitle">{{ $notification->status->toPersian() }}</small>
            </div>
            <div class="list-col sm text-success text-center align-items-center">
                <small class="subtitle">{{ to_persian($notification->success_count) }}</small>
            </div>
            <div class="list-col sm text-danger text-center align-items-center">
                <small class="subtitle">{{ to_persian($notification->failed_count) }}</small>
            </div>
            <div class="list-col sm text-center align-items-center">
                <small class="subtitle">{{ $notification->last_sent_notifier }}</small>
            </div>
        </div>
        <div class="d-flex align-items-center">
            @if($notification->status->isEditable())
                <span data-jsc="ajax-request" data-method="GET"
                      data-after-success="closure" data-fn="showMassEditForm"
                      data-target="#notification-edit-{{ $massNotification->id }}"
                      data-ajax='{"route": "{{ safe_route('core.mass-notifications.edit', $massNotification->id) }}"}'
                      class="row-icon btn-circle sm si-edit-3"></span>
            @endif
            <span data-jsc="footer.footinfo" class="row-icon btn-circle sm si-info"></span>
        </div>
    </div>
    <div class="footer footinfo">
        <div class="table-responsive-all">
            <table class="bg-white">
                <thead>
                <tr>
                    <th>محتوا</th>
                    <th class="text-center">نحوه ارسال</th>
                    <th class="text-center">ارسال های موفق</th>
                    <th class="text-center">ارسال های ناموفق</th>
                    <th class="text-center">تاریخ ارسال</th>
                </tr>
                </thead>
                <tbody>
                @foreach($notification->items as $item)
                    <tr>
                        <td class="lh-1-75 py-3">{!! nl2br($item->message) !!}</td>
                        <td class="text-center">{{ $item->channel->toPersian() }}</td>
                        <td class="text-center text-success">{{ to_persian($item->success_count) }}</td>
                        <td class="text-center text-danger">{{ to_persian($item->failed_count) }}</td>
                        <td class="text-center">{{ $item->sent_at }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($notification->status->isEditable())
        <div id="notification-edit-{{ $massNotification->id }}" class="footer edit gap-0"></div>
    @endif
</div>
