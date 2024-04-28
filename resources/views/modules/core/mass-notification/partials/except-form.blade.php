<div class="row">
    <div class="col-12">
        <div class="list-row-simple m-0">
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="lg">مشخص کنید اطلاعیه به چه کاربرانی <span class="text-danger">نباید</span> ارسال شود</label>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <label>انتخاب دسته</label>
                        <select name="except_batches[]" class="select2-standard" multiple
                                data-ajax_url="{{ safe_route('core.mass-notifications.getForSelect') }}"
                                data-placeholder="جستجو کاربران براساس جایگاه، نقش کاربری، محصولات، دوره ها و ...">
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    @include('Component::user-select', [
                        'name' => 'except_user_ids',
                    ])
                </div>
            </div>
        </div>
    </div>
</div>
