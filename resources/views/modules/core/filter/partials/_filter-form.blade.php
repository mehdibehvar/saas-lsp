<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{route('core.filter.save')}}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.filter.list') }}">
    @isset($filter)
        <input type="hidden" name="filter_id" value="{{$filter->id}}">
    @endisset
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $filter->name_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام انگلیسی</label>
            <input type="text" name="name_en" value="{{ $filter->name_en ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>دسته‌بندی</label>
            <select name="categories" class="select-js-category">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                            @if(isset($filter) && in_array($category->id,$filter->categories()->get()->pluck('id')->toArray())) selected="selected" @endif>{{ $category->name_fa }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>نوع</label>
            <select name="type" id="" class="select-js-type">
                @foreach($filterTypes as $type => $persianNameType)
                    <option value="{{ $type }}"
                            @if(isset($filter) && $filter->type === $type) selected @endif
                    >{{ $persianNameType }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>کلاس آیکون</label>
            <input type="text" name="icon" dir="ltr" value="{{ $filter->icon ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>موجودیت</label>
            <select name="entity" id="" class="select-js-type">
                @foreach($filterEntities as $entity => $persianNameEntity)
                    <option value="{{ $entity }}"
                            @if(isset($filter) && $filter->entity === $entity) selected @endif
                    >{{ $persianNameEntity }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>ترتیب نمایش</label>
            <input type="number" name="sort_order" value="{{ $filter->sort_order ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4  col-12">
        <label>
            <input type="hidden" name="is_filterable" value="0"/>
            <input class="switch" type="checkbox"
                   value="1"
                   name="is_filterable" {{ isset($filter) && $filter->is_filterable ? 'checked' : '' }}>
            نمایش در لیست فیلترها
        </label>
    </div>

    <div class="col-lg-4 col-12">
        <label>
            <input type="hidden" name="is_important" value="0"/>
            <input class="switch" type="checkbox"
                   value="1"
                   name="is_important" {{ isset($filter) && $filter->is_important ? 'checked' : '' }}>
           ویژگی برجسته
        </label>
    </div>
    <div class="col-lg-4  col-12">
        <label>
            <input type="hidden" name="is_active" value="0"/>
            <input class="switch" type="checkbox"
                   value="1"
                   name="is_active" {{ isset($filter) && $filter->is_active ? 'checked' : '' }}>
            فعال
        </label>
    </div>
    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>

@section("footer")
    @include('Script::magic-suggest')
    <script>
        $('.select-js-category').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
    </script>
@endsection
