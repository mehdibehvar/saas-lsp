<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{safe_route('marketing.promotion-position.save')}}">
    @csrf
    <input type="hidden" name="backurl"
           value="{{ safe_route('marketing.promotion-position.list') }}">
    @isset($promotionPosition)
        <input type="hidden" name="promotion_position_id" value="{{$promotionPosition->id}}">
    @endisset
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $promotionPosition->name_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $promotionPosition->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group ltr">
            <label>Slug</label>
            <input type="text" name="slug" value="{{$promotionPosition->slug ?? ''}}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>طول (پیکسل)</label>
            <input type="number" name="width" value="{{ $promotionPosition->width ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>عرض (پیکسل)</label>
            <input type="number" name="height" value="{{ $promotionPosition->height ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label for="parent">مکان نمایش</label>
            <select name="container" class="select2">
                @foreach($containers as $name => $persianName)
                    <option
                        value="{{ $name }}" {{ $promotionPosition?->container == $name ? 'selected' : '' }}>{{ $persianName }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label for="parent">نوع بنرها</label>
            <select name="banner_type" class="select2">
                @foreach($bannerTypes as $name => $persianName)
                    <option
                        value="{{ $name }}" {{ $promotionPosition?->banner_type == $name ? 'selected' : '' }}>{{ $persianName }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
