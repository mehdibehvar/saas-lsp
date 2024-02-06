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
            <input type="button" id="test-submit" class="bg-secondary-2"
                   style="max-width: 135px" value="ارسال تست"
                   data-action="{{ route('core.notification-instant.testSend') }}"
                   data-primary_action="{{ route('core.notification-instant.send') }}" />
        </div>
    </div>
</div>
