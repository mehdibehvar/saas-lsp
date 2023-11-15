<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{route('core.attribute.value.save')}}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.attribute.list',['entity'=> request('entity'),'category_id'=> request('category_id')]) }}">
    <input type="hidden" name="attribute_id" value="{{$attribute->id}}">
    @isset($value)
        <input type="hidden" name="attribute_value_id" value="{{$value->id}}">
    @endisset
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="value_fa" value="{{ $value->value_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group ltr">
            <label>English Name</label>
            <input type="text" name="value_en" class="ltr" value="{{ $value->value_en ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>رنگ</label>
            <input type="color" name="color_code" value="{{ $value->color_code ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group rtl">
            <label>آیکن</label>
            <input type="text" name="class_icon" class="rtl" value="{{ $value->icon_class ?? '' }}">
        </div>
    </div>
    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>

@section("footer")
    @include('Script::magic-suggest')
    <script type="module">
        $('.select-js-category').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
    </script>
@endsection
