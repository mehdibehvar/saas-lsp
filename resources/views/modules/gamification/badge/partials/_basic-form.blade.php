<div class="tab-content active">
    @php

    $unique_id = create_unique_id();
@endphp
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>نام فارسی</label>
                        <input type="text" name="name_fa" value="{{ $badge->name_fa ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>نام انگلیسی</label>
                        <input type="text" name="name_en" value="{{ $badge->name_en ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="payload[title]" value="{{ $badge->payload['title'] ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="row">
                        <div class="col-8">
                            <div class="input-group">
                                <label>نام گروه</label>
                                <input type="text" name="badge_group" value="{{ $badge->badge_group ?? '' }}">
                            </div>
                        </div>
                        <div class="col-4">
                            <input type="number" name="order_in_group" class="text-center ltr" placeholder="رتبه"
                                   value="{{ $badge->order_in_group ?? '' }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12" id="app">
                    {{-- <label class="btn w-100 full position-relative" for="icon_url">
                        @if(isset($badge) && $badge->icon_url)
                            <img src="{{ $badge->icon_url }}" alt="{{ $badge->name_fa }}">
                            <span>تصویر ایکون</span>
                        @else
                            <i class="si-paperclip-r"></i>
                            <span>تصویر ایکون</span>
                        @endif
                    </label> --}}
                    <v-uploader
                    :simple-uploader="true"
                    :has-drop-zone="false"
                    unique-id="{{ $unique_id }}"
                    uploader-text="تصویر ایکون"
                    collection-name="documents">
                    </v-uploader>
                    <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                </div>
                <div class="col-12">
                    <label for="description">توضیحات</label>
                    <textarea name="payload[description]" id="description" rows="2">{{ $badge->payload['description'] ?? '' }}</textarea>
                </div>
                <div class="col-sm-8 col-12">
                    <label>
                        <input class="switch" type="checkbox" name="is_active" {{ isset($badge) && $badge->is_active ? 'checked' : '' }}>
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
