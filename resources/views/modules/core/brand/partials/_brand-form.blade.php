<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{safe_route('core.brand.api.admin.v3.brand.store')}}">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    <input type="hidden" name="backurl" value="{{ safe_route('core.brand.list') }}">
    @isset($brand)
        <input type="hidden" name="brand_id" value="{{$brand->id}}">
    @endisset
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $brand->name_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $brand->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group ltr">
            <label>Slug</label>
            <input type="text" name="slug" value="{{$brand->slug ?? ''}}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label
                style="min-width: auto">{!! isset($brand->logo['url']) && $brand->logo['url'] !== '' ? '<img style="height:60%" src="'.$brand->logo['url'].'" alt="'.$brand->name.'" />' : 'تصویر' !!}</label>
            <label class="btn primary full position-relative" for="file-image">
                آپلود<span
                    class="d-none d-sm-inline-flex">لوگو</span>
                <input type="file" name="logo" id="file-image" class="d-none">
            </label>
        </div>
    </div>
    <div class="col-lg-12 col-12">
        <div class="input-group">
            <label>توضیحات</label>
            <input type="text" name="description" value="{{ $brand->description ?? '' }}">
        </div>
    </div>
    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>

@section("footer")
@endsection
@section("header")
    <style>
        span.select2-container.select2-container--default.select2-container--open {
            z-index: 10000000000000000000;
        }
    </style>
@endsection
