<div class="tab-content send-to p-4 row">
    <div class="col-12">
        <h3>ارسال به :</h3>
        <p>مشخص کنید اطلاعیه به چه کاربرانی ارسال شود.</p>
    </div>
    <div class="col-12 d-flex justify-items-center align-items-center gap-2">
        <div class="input-group">
            <label>انتخاب دسته</label>
            <select name="send_to_batches[]" class="select2-standard" multiple
                    data-ajax_url="{{ route('core.mass-notifications.getForSelect') }}"
                    data-placeholder="جستجو کاربران براساس جایگاه، نقش کاربری، محصولات، دوره ها و ...">
                @isset($sendTo)
                    @foreach($sendTo->batches as $key => $value)
                        <option selected value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                @endisset
            </select>
        </div>
    </div>
    <div class="col-12 d-flex justify-items-center align-items-center gap-2">
        @include('Component::user-select', [
            'name' => 'send_to_user_ids',
            'defaults' => $sendTo->users ?? []
        ])
    </div>
    <div class="col-12">
        <button type="button" data-target_tab=".except"
                class="btn-outline-primary d-flex me-auto px-4">مرحله بعد</button>
    </div>
</div>
