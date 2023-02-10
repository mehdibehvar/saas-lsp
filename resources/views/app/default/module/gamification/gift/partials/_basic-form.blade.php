<div class="tab-content active">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>نوع</label>
                        <select name="gift_type" id="gift_type">
                            <option value="">انتخاب کنید ...</option>
                            @foreach(\App\Modules\Gamification\Enums\GiftType::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ old('gift_type') == $case->value || (isset($gamificationGift) && $gamificationGift->gift_type == $case)  ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12"></div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>نوع دسترسی</label>
                        <select name="access_mode" id="access_mode">
                            <option value="">انتخاب کنید ...</option>
                            @foreach(\App\Modules\Gamification\Enums\GiftAccessMode::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ old('access_mode') == $case->value || (isset($gamificationGift) && $gamificationGift->access_mode == $case)  ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>سازمان</label>
                        <select name="organization_id" id="organization_id">
                            <option value="">انتخاب کنید ...</option>
                            @foreach($organizations as $id => $name)
                                <option value="{{ $id }}"
                                    {{ old('organization_id') == $id || (isset($gamificationGift) && $gamificationGift->organization_id == $id)  ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input">
                        <input type="text" name="title" value="{{ $gamificationGift->title ?? '' }}">
                        <label>عنوان</label>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input">
                        <input type="number" name="price_value" value="{{ $gamificationGift->price_value ?? '' }}">
                        <label>ارزش هدیه به تومان</label>
                    </div>
                </div>
                <div class="col-12">
                    <label for="description">توضیحات</label>
                    <textarea name="description" id="description" rows="2">{{ $gamificationGift->description ?? '' }}</textarea>
                </div>
                <div class="col-sm-8 col-12">
                    <label>
                        <input class="switch" type="checkbox" name="is_active" {{ $gamificationGift->is_active ? 'checked' : '' }}>
                        وضعیت فعال / غیرفعال باشد
                    </label>
                </div>
                <div class="col-12 col-sm-4 col-md-2 me-auto">
                    <button type="submit" class="btn-primary w-100">ذخیره
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
                <div class="col-12">
                    <div class="ajax-response"></div>
                </div>
            </div>
        </div>
    </div>
</div>
