<div class="tab-content active">
    @php
        $unique_id = create_unique_id();
    @endphp
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>نوع</label>
                        <select name="type" id="type">
                            <option value="">انتخاب کنید ...</option>
                            @foreach (\App\Modules\Gamification\Unit\Enums\UnitType::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ old('type') == $case->value || (isset($unit) && $unit->type == $case) ? 'selected' : '' }}>
                                    {{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>نام فارسی</label>
                        <input type="text" name="name_fa" value="{{ $unit->name_fa ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>نام انگلیسی</label>
                        <input type="text" name="name_en" value="{{ $unit->name_en ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>ارزش واحد (تومان)</label>
                        <input type="number" name="price" value="{{ $unit->price ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>قابل خرید</label>
                        <select name="is_buyable" id="is_buyable">
                            <option value="0"
                                {{ old('is_buyable') == 0 || (!isset($unit) || $unit->is_buyable == 0) ? 'selected' : '' }}>
                                خیر
                            </option>
                            <option value="1"
                                {{ old('is_buyable') == 1 || (isset($unit) && $unit->is_buyable == 1) ? 'selected' : '' }}>
                                بله
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>قابل نقد کردن</label>
                        <select name="is_cashable" id="is_cashable">
                            <option value="0"
                                {{ old('is_buyable') == 0 || (!isset($unit) || $unit->is_buyable == 0) ? 'selected' : '' }}>
                                خیر
                            </option>
                            <option value="1"
                                {{ old('is_buyable') == 1 || (isset($unit) && $unit->is_buyable == 1) ? 'selected' : '' }}>
                                بله
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="payload[title]" value="{{ $unit->payload['title'] ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-6 col-12" id="app">
{{--                    <label class="btn w-100 full position-relative" for="icon_url">--}}
{{--                        @if (isset($unit) && $unit->icon_url)--}}
{{--                            <img src="{{ $unit->icon_url }}" alt="{{ $unit->name_fa }}">--}}
{{--                            <span>تصویر ایکون</span>--}}
{{--                        @else--}}
{{--                            <i class="si-paperclip-r"></i>--}}
{{--                            <span>تصویر ایکون</span>--}}
{{--                        @endif--}}

{{--                    </label>--}}
                    @if(isset($unit))
                        <v-uploader
                            :simple-uploader="true"
                            entity-id="{{ $unit->id }}"
                            entity-type="{{ $unit->getMorphClass() }}"
                            uploader-text="تصویر ایکون"
                            collection-name="logo">
                        </v-uploader>
                    @else
                        <v-uploader
                            :simple-uploader="true"
                            unique-id="{{ $unique_id }}"
                            uploader-text="تصویر ایکون"
                            collection-name="logo">
                        </v-uploader>
                        <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                    @endif
                </div>

                <div class="col-12">
                    <label for="description">توضیحات</label>
                    <textarea name="payload[description]" id="description"
                              rows="2">{{ $unit->payload['description'] ?? '' }}</textarea>
                </div>
                <div class="col-sm-8 col-12">
                    <label>
                        <input class="switch" type="checkbox" name="is_active"
                            {{ isset($unit) && $unit->is_active ? 'checked' : '' }}>
                        وضعیت فعال
                    </label>
                </div>
                <div class="col-12 col-sm-4 col-md-2 me-auto">
                    <button type="submit" class="btn-primary w-100">ذخیره
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
