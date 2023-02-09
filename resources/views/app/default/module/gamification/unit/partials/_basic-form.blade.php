<div class="tab-content active">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>نوع</label>
                        <select name="type" id="type">
                            <option value="">انتخاب کنید ...</option>
                            @foreach(\App\Modules\Gamification\Enums\UnitType::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ old('type') == $case->value || (isset($gamificationUnit) && $gamificationUnit->type == $case)  ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input">
                        <input type="text" name="name_fa" value="{{ $gamificationUnit->name_fa ?? '' }}">
                        <label>نام فارسی</label>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input">
                        <input type="text" name="name_en" value="{{ $gamificationUnit->name_en ?? '' }}">
                        <label>نام انگلیسی</label>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input">
                        <input type="text" name="payload[title]" value="{{ $gamificationUnit->payload['title'] ?? '' }}">
                        <label>عنوان</label>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>قابل خرید</label>
                        <select name="is_buyable" id="is_buyable">
                            <option
                                value="0" {{ old('is_buyable') == 0 || (! isset($gamificationUnit) || $gamificationUnit->is_buyable == 0)  ? 'selected' : '' }}>
                                خیر
                            </option>
                            <option
                                value="1" {{ old('is_buyable') == 1 || (isset($gamificationUnit) && $gamificationUnit->is_buyable == 1)  ? 'selected' : '' }}>
                                بله
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>قابل نقد کردن</label>
                        <select name="is_cashable" id="is_cashable">
                            <option
                                value="0" {{ old('is_buyable') == 0 || (! isset($gamificationUnit) || $gamificationUnit->is_buyable == 0)  ? 'selected' : '' }}>
                                خیر
                            </option>
                            <option
                                value="1" {{ old('is_buyable') == 1 || (isset($gamificationUnit) && $gamificationUnit->is_buyable == 1)  ? 'selected' : '' }}>
                                بله
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="number" name="price" value="{{ $gamificationUnit->price ?? '' }}">
                        <label>ارزش واحد (تومان)</label>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <label class="btn w-100 full position-relative" for="icon_image">
                        <i class="si-paperclip-r"></i> تصویر ایکون
                        <input type="file" name="icon_image" id="icon_image" class="d-none">
                    </label>
                </div>
                <div class="col-12">
                    <label for="description">توضیحات</label>
                    <textarea name="payload[description]" id="description" rows="2">{{ $gamificationUnit->payload['description'] ?? '' }}</textarea>
                </div>
                <div class="col-12">
                    <label for="icon_code">کد svg ایکون</label>
                    <textarea name="icon_code" id="icon_code" rows="3" class="ltr">{{ $gamificationUnit->icon_code ?? '' }}</textarea>
                </div>
                <x-section-role-selector :selectedRoles="$gamificationUnit->access_for ?? []" :inputName="'access_for'"></x-section-role-selector>
                <div class="col-sm-8 col-12">
                    <label>
                        <input class="switch" type="checkbox" name="is_active"
                            {{ isset($gamificationUnit) && $gamificationUnit->is_active ? 'checked' : '' }}>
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
