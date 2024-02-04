<div class="tab-content except p-4 row">
    <div class="col-12">
        <h3>به جز:</h3>
        <p>مشخص کنید اطلاعیه به چه کاربرانی نباید ارسال شود.</p>
    </div>
    <div class="col-12 d-flex justify-items-center align-items-center gap-2">
        <div class="input-group">
            <label>انتخاب دسته</label>
            <select name="except_batches[]" class="select2-standard" multiple
                    data-ajax_url="{{ route('core.notification-instant.getForSelect') }}"
                    data-placeholder="جستجو کاربران براساس جایگاه، نقش کاربری، محصولات، دوره ها و ...">
            </select>
        </div>
    </div>
    <div class="col-12 d-flex justify-items-center align-items-center gap-2">
        @include('Component::user-select', [
            'name' => 'except_user_ids',
            'id' => 'except_user_ids',
        ])
    </div>
    <div class="col-12 d-flex">
        <button type="button" data-target_tab=".timing"
                class="btn-outline-primary d-flex me-auto px-4">مرحله بعد</button>
    </div>
</div>
