<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="list-col full">
                <div class="title md">{{ $announcement->title }}</div>
                <span class="subtitle"></span>
            </div>
        </div>
        <div class="list-col sm fs-14 text-secondary-50">{{ isset($announcement->starts_at) ? verta($announcement->starts_at)->format('Y-m-d') : '' }}</div>
        <div class="list-col sm fs-14 text-secondary-50">{{ isset($announcement->expires_at) ? verta($announcement->expires_at)->format('Y-m-d') : '' }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a href="" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('core.announcement.delete', $announcement->id) }}","backurl":"{{ route('core.announcement.list') }}","header":"حذف اعلامیه","message":"آیا قصد دارید این اعلامیه را حذف کنید؟","btn":"حذف"}'></a>
            <a href="{{ route('core.announcement.edit', $announcement->id) }}"
               class="row-icon btn-circle sm si-edit-3"></a>
        </div>
    </div>
    <div class="footer footinfo">
        <div class="card-inline">{!! $announcement->content !!}</div>
    </div>
</div>
