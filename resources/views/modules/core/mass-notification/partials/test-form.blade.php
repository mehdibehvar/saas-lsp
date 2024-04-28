<div class="row">
    <div class="col-12">
        <div class="list-row-simple m-0">
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="lg">با تست این اطلاعیه از عملکرد آن اطمینان پیدا کنید</label>
                </div>
                <div class="col-xl-4 col-md-5 col-sm-6">
                    <div class="input-group">
                        <label>موبایل</label>
                        <input type="text" class="ltr" name="mobile" value="{{ $currentUser->mobile }}">
                    </div>
                </div>
                <div class="col-xl-4 col-md-5 col-sm-6">
                    <div class="input-group">
                        <label>ایمیل</label>
                        <input type="text" class="ltr" name="email" value="{{ $currentUser->email }}">
                    </div>
                </div>
                <div class="col-xl-4 col-md-2 d-flex">
                    <button type="button" class="btn-primary test-submit me-auto me-md-0"
                            data-action="{{ safe_route('core.mass-notifications.testSend') }}"
                            data-primary_action="{{ isset($massNotification) ? safe_route('core.mass-notifications.update', $massNotification->id) : safe_route('core.mass-notifications.store') }}">
                        ارسال تست
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    button.spinner-left {
        --spinner-color: var(--btn-color-hover);
    }
</style>
