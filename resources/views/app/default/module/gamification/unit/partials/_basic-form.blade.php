<div class="tab-content active">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-9">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="name_fa" value="{{ $gamificationUnit->name_fa ?? '' }}">
                        <label>عنوان فارسی</label>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="name_en" value="{{ $gamificationUnit->name_en ?? '' }}">
                        <label>عنوان انگلیسی</label>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input-group">
                        <label>نوع</label>
                        <select name="type" id="type">
                            <option value="">انتخاب کنید ...</option>
                            @foreach(\App\Modules\Gamification\Enums\UnitType::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ old('type') == $case->value || (isset($gamificationUnit) && $gamificationUnit->type == $case)  ? 'selected' : '' }}>{{ $case->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input-group">
                        <label>قابلیت خرید</label>
                        <select name="is_buyable" id="is_buyable">
                            <option value="0" {{ old('is_buyable') == 0 || (isset($gamificationUnit) && $gamificationUnit->is_buyable == 0)  ? 'selected' : '' }}>خیر</option>
                            <option value="1" {{ old('is_buyable') == 1 || (isset($gamificationUnit) && $gamificationUnit->is_buyable == 1)  ? 'selected' : '' }}>بله</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="price" value="{{ $gamificationUnit->price ?? '' }}">
                        <label>ارزش unit (تومان)</label>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <label class="btn w-100 full position-relative" for="icon_image">
                        <i class="si-paperclip-r"></i> تصویر ایکون
                        <input type="file" name="icon_image" id="icon_image" class="d-none">
                    </label>
                </div>
                <div class="col-12">
                                <textarea name="icon_code" rows="3" class="ltr"
                                          placeholder="کد ایکون">{{ $gamificationUnit->icon_code ?? '' }}</textarea>
                </div>
                <div class="col-4">
                    <button type="submit" class="btn-primary w-100">ایجاد unit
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
