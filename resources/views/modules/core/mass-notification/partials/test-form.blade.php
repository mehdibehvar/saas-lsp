<div class="tab-content test p-4 row">
    <div class="col-12">
        <h3>تست اطلاعیه:</h3>
        <p>با تست این اطلاعیه از عملکرد آن اطمینان پیدا کنید.</p>
    </div>
    <div class="col-lg-10 col-12">
        <div class="input-group">
            <label class="justify-content-center">موبایل</label>
            <input type="text" class="ltr" name="mobile" value="{{ $currentUser->mobile }}">
            <label class="justify-content-center">ایمیل</label>
            <input type="text" class="ltr" name="email" value="{{ $currentUser->email }}">
            <button type="button" id="test-submit" class="bg-secondary-2" style="max-width: 135px"
                   data-action="{{ route('core.mass-notifications.testSend') }}"
                   data-primary_action="{{ isset($massNotification) ? route('core.mass-notifications.update', $massNotification->id) : route('core.mass-notifications.store') }}">
                ارسال تست
            </button>
        </div>
    </div>
</div>
<style>
    button.spinner-left {
        --spinner-color: var(--btn-color-hover);
    }
</style>
