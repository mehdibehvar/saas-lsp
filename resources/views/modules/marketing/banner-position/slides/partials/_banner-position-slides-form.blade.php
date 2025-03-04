@if ($bannerPosition->banner_type === \App\Modules\Marketing\BannerPosition\Enums\BannerPositionType::Image->value)
    <div class="d-flex align-items-center justify-content-center gap-4 my-4">
        <div>
            <img src="{{ $bannerPositionSlide->image->url ?? '' }}" style="max-height:150px">
        </div>
    </div>
@endif
<?php
$unique_id = create_unique_id();
?>
<form class="content row" enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form"
    action="{{ safe_route('marketing.banner-position.slide.save') }}">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    <input type="hidden" name="backurl"
        value="{{ $backUrl }}">
    <input type="hidden" name="banner_position_id" value="{{$bannerPosition->id}}">
    <input type="hidden" name="unique_id" value="{{ $unique_id}}">

    @isset($bannerPositionSlide)
        <input type="hidden" name="banner_position_slide_id" value="{{ $bannerPositionSlide->id }}">
    @endisset
    @if ($bannerPosition->banner_type === \App\Modules\Marketing\BannerPosition\Enums\BannerPositionType::Image->value)
        <div class="col-lg-3 col-12">
            @if(!isset($bannerPositionSlide))
                <v-uploader :simple-uploader="true"
                            :has-preview="true"
                            uploader-text="بنر تصویری"
                            uploader-class="mt-auto h-md"
                            clear-media="0"
                            collection-name="image"
                            unique-id="{{ $unique_id }}">
                </v-uploader>
            @else
                <v-uploader :simple-uploader="true"
                            :has-preview="true"
                            uploader-text="بنر تصویری"
                            uploader-class="mt-auto h-md"
                            clear-media="0"
                            collection-name="image"
                            entity-id="{{ $bannerPositionSlide->id }}"
                            entity-type="{{(new \App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides())->getMorphClass()}}">
                </v-uploader>
            @endif
        </div>
    @endif
    <div class="col-12">
        <div class="input-group">
            <label>لینک</label>
            <input type="text" class="ltr" placeholder='https://www.your-link...' name="link"
                value="{{ $bannerPositionSlide->link ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>عنوان اسلاید</label>
            <input type="text" placeholder="عنوان اسلاید را وارد نمائید." name="title" value="{{ $bannerPositionSlide->title ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>زیرعنوان</label>
            <input type="text" placeholder="زیرعنوان را وارد نمائید" name="subtitle" value="{{ $bannerPositionSlide->subtitle ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>تاریخ شروع نمایش</label>
            <input type="text" class="datepicker ltr" name="starts_at"
                   value="{{$bannerPositionSlide?->starts_at?->main ? \Carbon\Carbon::parse($bannerPositionSlide?->starts_at->main) : '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>تاریخ پایان نمایش</label>
            <input type="text" class="datepicker ltr" name="ends_at"
                   value="{{$bannerPositionSlide?->ends_at?->main ? \Carbon\Carbon::parse($bannerPositionSlide?->ends_at->main) : '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>ترتیب نمایش</label>
            <input type="number" name="sort_order" value="{{ $bannerPositionSlide->sort_order ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>زمان نمایش شمارنده اتمام (به ساعت) </label>
            <input type="number" name="display_time_counter_hours"
                   value="{{ $bannerPositionSlide->display_time_counter_hours ?? '0' }}">
        </div>
    </div>
    @if ($bannerPosition->banner_type === \App\Modules\Marketing\BannerPosition\Enums\BannerPositionType::Html->value)
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label for="parent">پترن پس زمینه</label>
                <select name="bg_pattern" class="select2">
                    @for ($i = 1; $i <= 20; $i++)
                        <option value="{{ $i }}"
                            {{$bannerPositionSlide?->bg_pattern == $i ? 'selected' : '' }}>
                            پترن {{ $i }}</option>
                    @endfor
                </select>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label>رنگ</label>
                <input type="color" name="color" value="{{ $bannerPositionSlide->color ?? '' }}">
            </div>
        </div>
    @endif
    <div class="col-12 col-sm-12 me-auto d-flex align-items-center justify-content-around">
        <label>
            <input class="switch" type="checkbox" value="1" name="is_active"
                {{ isset($bannerPositionSlide) && $bannerPositionSlide->is_active ? 'checked' : '' }}>
            فعال
        </label>
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
