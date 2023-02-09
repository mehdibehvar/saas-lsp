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
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="payload[title]" value="{{ $gamificationUnit->payload['title'] ?? '' }}">
                        <label>عنوان</label>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="price" value="{{ $gamificationUnit->price ?? '' }}">
                        <label>ارزش واحد (تومان)</label>
                    </div>
                </div>
                <div class="col-12">
                    <label for="description">توضیحات</label>
                    <textarea name="payload[description]" id="description" rows="2">{{ $gamificationUnit->payload['description'] ?? '' }}</textarea>
                </div>
                <div class="col-lg-6 col-12">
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
                <div class="col-lg-6 col-12">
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
                    <div class="input-group">
                        <label>وضعیت</label>
                        <select name="is_active" id="is_active">
                            <option
                                value="0" {{ old('is_active') == 0 || (! isset($gamificationUnit) || $gamificationUnit->is_active == 0)  ? 'selected' : '' }}>
                                غیرفعال
                            </option>
                            <option
                                value="1" {{ old('is_buyable') == 1 || (isset($gamificationUnit) && $gamificationUnit->is_active == 1)  ? 'selected' : '' }}>
                                فعال
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <label class="btn w-100 full position-relative" for="icon_image">
                        <i class="si-paperclip-r"></i> تصویر ایکون
                        <input type="file" name="icon_image" id="icon_image" class="d-none">
                    </label>
                </div>
                <div class="col-12">
                    <label for="icon_code">کد svg ایکون</label>
                    <textarea name="icon_code" id="icon_code" rows="3" class="ltr">{{ $gamificationUnit->icon_code ?? '' }}</textarea>
                </div>
                <div class="col-12 mt-2 mb-4">
                    <div class="row">
                        <p class="d-flex align-items-center">
                            <span class="ms-3">در دسترس چه کاربرانی باشد؟</span>
                            <label class="btn btn-outline-secondary sm me-auto">
                                <input type="checkbox" data-jsc="checked-all" data-name="access_for">
                                <span class="fs-14">انتخاب همه</span>
                            </label>
                        </p>
                        <div class="col-6 col-lg-3 col-sm-4">
                            <div class="card-checked">
                                <p class="text">دانشجویان</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->access_for['roles']) && in_array('user', $gamificationUnit->access_for['roles']) ? 'checked' : '' }}
                                       type="checkbox" name="access_for[roles][]" value="user">
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-sm-4">
                            <div class="card-checked">
                                <p class="text">مدرسین</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->access_for['roles']) && in_array('teacher', $gamificationUnit->access_for['roles']) ? 'checked' : '' }}
                                       type="checkbox" name="access_for[roles][]" value="teacher">
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-sm-4">
                            <div class="card-checked">
                                <p class="text">مشاورین</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->access_for['roles']) && in_array('mentor', $gamificationUnit->access_for['roles']) ? 'checked' : '' }}
                                       type="checkbox" name="access_for[roles][]" value="mentor">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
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
