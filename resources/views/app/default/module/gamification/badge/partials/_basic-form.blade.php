<div class="tab-content active">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-4 col-12">
                    <div class="input">
                        <input type="text" name="name_fa" value="{{ $gamificationBadge->name_fa ?? '' }}">
                        <label>نام فارسی</label>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input">
                        <input type="text" name="name_en" value="{{ $gamificationBadge->name_en ?? '' }}">
                        <label>نام انگلیسی</label>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="row">
                        <div class="col-8">
                            <div class="input">
                                <input type="text" name="badge_group" value="{{ $gamificationBadge->badge_group ?? '' }}">
                                <label>نام گروه</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <input type="number" name="order_in_group" class="text-center ltr" placeholder="رتبه"
                                   value="{{ $gamificationBadge->order_in_group ?? '' }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="payload[title]" value="{{ $gamificationBadge->payload['title'] ?? '' }}">
                        <label>عنوان</label>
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
                    <textarea name="payload[description]" id="description" rows="2">{{ $gamificationBadge->payload['description'] ?? '' }}</textarea>
                </div>
                <div class="col-12">
                    <label for="icon_code">کد svg ایکون</label>
                    <textarea name="icon_code" id="icon_code" rows="3" class="ltr">{{ $gamificationBadge->icon_code ?? '' }}</textarea>
                </div>
                <div class="col-sm-8 col-12">
                    <label>
                        <input class="switch" type="checkbox" name="is_active" {{ $gamificationBadge->is_active ? 'checked' : '' }}>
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
