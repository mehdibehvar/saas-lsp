<div class="row">
    <div class="col-12">
        <div class="list-row-simple m-0">
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="lg">مشخص کنید اطلاعیه به چه کاربرانی ارسال شود</label>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <label>دسته</label>
                        <select name="send_to_batches[]" class="select2-standard" multiple
                                data-ajax_url="{{ safe_route('core.mass-notifications.getForSelect') }}"
                                data-placeholder="جستجو کاربران براساس جایگاه، نقش کاربری، محصولات، دوره ها و ...">
                            @isset($sendTo)
                                @foreach($sendTo->batches as $key => $value)
                                    <option selected value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    @include('Component::user-select', [
                        'name' => 'send_to_user_ids',
                        'defaults' => $sendTo->users ?? []
                    ])
                </div>
            </div>
        </div>
    </div>
</div>
