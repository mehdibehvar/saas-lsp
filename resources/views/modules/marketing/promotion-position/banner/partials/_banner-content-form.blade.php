@if(isset($bannerContent) && $promotionPosition->is_image_type)
    <div class="d-flex align-items-center justify-content-center gap-4 my-4">
        <div>
            <img src="{{Storage::url($bannerContent->desktop_image_url)}}" style="max-height:150px">
        </div>
        <div>
            <img src="{{Storage::url($bannerContent->mobile_image_url)}}" style="max-height:150px">
        </div>
    </div>
@endif
<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{route('marketing.promotion-position.banner.save',$promotionPosition->id)}}">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    <input type="hidden" name="backurl"
           value="{{ route('marketing.promotion-position.banner.list',$promotionPosition->id) }}">
    <input type="hidden" name="promotion_position_id" value="{{$promotionPosition->id}}">

    @isset($bannerContent)
        <input type="hidden" name="banner_content_id" value="{{$bannerContent->id}}">
    @endisset
    @if($promotionPosition->is_image_type)
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label
                    style="min-width: auto">{!! isset($bannerContent->desktop_image_url) ? '<img style="height:60%" src="'.Storage::url($bannerContent->desktop_image_url).'" alt="'.$bannerContent->desktop_image_url.'" />' : 'تصویر دسکتاپ' !!}</label>
                <label class="btn primary full position-relative" for="file-image1">
                    آپلود<span
                        class="d-none d-sm-inline-flex">تصویر دسکتاپ</span>
                    <input type="file" name="desktop_image" id="file-image1" class="d-none">
                </label>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label
                    style="min-width: auto">{!! isset($bannerContent->mobile_image_url) ? '<img style="height:60%" src="'.Storage::url($bannerContent->mobile_image_url).'" alt="'.$bannerContent->mobile_image_url.'" />' : 'تصویر موبایل' !!}</label>
                <label class="btn primary full position-relative" for="file-image2">
                    آپلود<span
                        class="d-none d-sm-inline-flex">تصویر موبایل</span>
                    <input type="file" name="mobile_image" id="file-image2" class="d-none">
                </label>
            </div>
        </div>
    @endif
    <div class="col-lg-12 col-12">
        <div class="input-group">
            <label>لینک</label>
            <input type="text" class="ltr" name="link" value="{{ $bannerContent->link ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>عنوان</label>
            <input type="text" name="title" value="{{ $bannerContent->title ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>زیرعنوان</label>
            <input type="text" name="subtitle" value="{{ $bannerContent->subtitle ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>تاریخ شروع نمایش</label>
            <input type="text" class="datepicker ltr" name="starts_at" value="{{ $bannerContent->starts_at ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>تاریخ پایان نمایش</label>
            <input type="text" class="datepicker ltr" name="ends_at" value="{{ $bannerContent->ends_at ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>ترتیب نمایش</label>
            <input type="number" name="sort_order" value="{{ $bannerContent->sort_order ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>زمان نمایش شمارنده اتمام (به ساعت) </label>
            <input type="number" name="display_time_counter_hours"
                   value="{{ $bannerContent->display_time_counter_hours ?? '0' }}">
        </div>
    </div>
    @if($promotionPosition->is_html_type)
        <div class="col-lg-4 col-12">
            <div class="input-group">
                <label for="parent">پترن پس زمینه</label>
                <select name="container" class="select2">
                    @for($i = 1;$i<=20;$i++)
                        <option
                            value="{{ $i }}" {{ $promotionPosition?->bg_pattern == $i ? 'selected' : '' }}>
                            پترن {{ $i }}</option>
                    @endfor
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-12">
            <div class="input-group">
                <label>رنگ</label>
                <input type="color" name="color" value="{{ $bannerContent->color ?? '' }}">
            </div>
        </div>
    @endif
    <div class="col-12 col-sm-12 me-auto d-flex align-items-center justify-content-around">
        <label>
            <input type="hidden" name="is_active" value="0"/>
            <input class="switch" type="checkbox"
                   value="1"
                   name="is_active" {{ isset($bannerContent) && $bannerContent->is_active ? 'checked' : '' }}>
            فعال
        </label>
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
@section('footer')
    @include('Script::date-picker')
@endsection
