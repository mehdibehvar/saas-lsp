<div class="tab-content messages p-4 active row" >
    <div class="col-12">
        <h3>محتوای اطلاعیه</h3>
        <p>متن، عنوان و نحوه ارسال اطلاعیه را مشخص کنید.</p>
    </div>
    <div class="col-12 mt-4">
        <div class="input-group">
            <label>عنوان</label>
            <input type="text" name="title" value="" required>
        </div>
    </div>
    @include('Component::_notification-global-section-form')
    <div class="footer">
        <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
        @foreach(array_keys(config('notification.variables')) as $varName)
            <div data-jsc="copy" data-value="{{ $varName }}"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                {{ $varName }}
            </div>
        @endforeach
    </div>
    <div class="col-12 mt-4">
        <div class="row d-flex align-items-center">
            <div class="col-10">
                <label class="d-flex align-items-center">
                    <input type="checkbox" name="with_duplicate_users" class="switch" checked>
                    <div>
                        <span>به ازای تمامی شرایط ممکن برای هر کاربر پیام ارسال انجام شود</span>
                        (<span class="text-warning">ممکن است یک کاربر بیش از یک پیام دریافت کند</span>)
                    </div>
                </label>
            </div>
            <div class="col-2">
                <button type="button" data-target_tab=".send-to"
                        class="btn-outline-primary d-flex me-auto px-4">مرحله بعد</button>
            </div>
        </div>
    </div>
</div>
