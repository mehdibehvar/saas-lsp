<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $hook->title_fa }}</span>
                <small class="subtitle">{{ $hook->title_en }}</small>
            </div>

            <div class="list-col lg d-inline-block">
                <span class="subtitle fs-13 fa-number">مجموع تعداد دانلودها: {{ $hook->file_downloads_sum }}</span>
                <span class="subtitle fs-13 fa-number">تعداد لید ایجاد شده: {{ $hook->new_users_count }}</span>
                <span class="subtitle fs-13 fa-number">تعداد کاربر جدید جذب شده: {{ $hook->new_users_count }}</span>
                <span class="subtitle fs-13 fa-number">تعداد بازدید: {{ to_persian($hook->views) }}</span>
                <span class="subtitle fs-13 fa-number"> نرخ تبدیل: {{ to_persian($hook->conversion_rate) }}</span>
            </div>
        </div>
        <div class="list-col align-items-end">
            <small class="subtitle" style="color:{{ $hook->status['color'] }}">{{ $hook->status['fa'] }}</small>
        </div>
        <a href="{{ route('cms.hook.excel', $hook->id)}}" data-tooltip="خروجی اکسل" class="row-icon btn-circle sm si-chart-bar"
           target="_blank"></a>
        <a href="{{ $hook->file_download_link }}" data-tooltip="فایل" class="row-icon btn-circle sm si-file-download" target="_blank"></a>
        <a href="{{ $hook->banner_download_link }}" data-tooltip="بنر" target="_blank" class="row-icon btn-circle sm si-image-download"></a>
        <span class="sm copy-toast row-icon btn-circle si-link-2-r" data-tooltip="کپی شورت لینک لندینگ" data-jsc="copy"
              data-value="{{ $hook->short_links['landing']['url'] }}"></span>
        <span class="sm copy-toast  row-icon btn-circle si-keyboard" data-tooltip="کپی شورت کد" data-jsc="copy"
              data-value="{{ $hook->form_short_code }}"></span>
        <a href="{{ route('cms.hook.edit', $hook->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <a class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ route('cms.hook.delete', $hook->id) }}","header":"حذف قلاب","message":"آیا قصد دارید این قلاب را حذف کنید؟","btn":"حذف"}'>
        </a>
    </div>
</div>
