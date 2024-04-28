<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
        @if(!is_null($attribute))
          action="{{safe_route('core.attribute.api.admin.v3.attribute.update', $attribute->id)}}"
        @else
          action="{{safe_route('core.attribute.api.admin.v3.attribute.store')}}"
        @endif
>
    @csrf
    <input type="hidden" name="backurl"
           value="{{ safe_route('core.attribute.list',['entity'=> request('entity'),'category_id'=> request('category_id'),'menu'=>request('menu'),'template'=> request('template')]) }}">
    @if(!is_null($attribute))
        @method('PUT')
        <input type="hidden" name="attribute_id" value="{{$attribute->id}}">
    @endif
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $attribute->name_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group ltr">
            <label>English Name</label>
            <input type="text" name="name_en" class="ltr" value="{{ $attribute->name_en ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>دسته‌بندی</label>
            <select name="categories[]" multiple class="select2">
                @foreach($transformer['categories'] as $category)
                    <option value="{{ $category->id }}"
                            @if(isset($attribute) && in_array($category->id,$attribute->categories->pluck('id')->toArray()) || request('category_id') == $category->id) selected="selected" @endif>{{ $category->name_fa }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>نوع</label>
            <select name="attribute_type" id="" class="select-js-type">
                @foreach($transformer['attribute-types']['persian-list'] as $type => $persianNameType)
                    <option value="{{ $type }}"
                            @if(isset($attribute) && $attribute->type === $type) selected @endif
                    >{{ $persianNameType }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>کلاس آیکون</label>
            <input type="text" name="icon" dir="ltr" value="{{ $attribute->icon ?? '' }}">
        </div>
    </div>
    @if(request()->has('entity'))
        <input type="hidden" name="attribute_entity" value="{{request()->get('entity')}}">
    @else
        <div class="col-lg-4">
            <div class="input-group">
                <label>موجودیت</label>
                <select name="attribute_entity" id="" class="select-js-type">
                    @foreach($transformer['attribute-entities']['persian-list'] as $entity => $persianNameEntity)
                        <option value="{{ $entity }}"
                                @if(isset($attribute) && $attribute->entity === $entity) selected @endif
                        >{{ $persianNameEntity }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif
    @if(request()->has('template'))
        <input type="hidden" name="attribute_template" value="{{request()->get('template')}}">
    @else
        <div class="col-lg-4">
            <div class="input-group">
                <label>قالب</label>
                <select name="attribute_template" id="" class="select-js-type">
                    @foreach($transformer['attribute-templates']['persian-list'] as $template => $persianNameTemplate)
                        <option value="{{ $template }}"
                                @if(isset($attribute) && $attribute->template === $template) selected @endif
                        >{{ $persianNameTemplate }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>ترتیب نمایش</label>
            <input type="number" name="sort_order" value="{{ $attribute->sort_order ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4  col-12">
        <label>
            <input type="hidden" name="is_filterable"/>
            <input class="switch" type="checkbox"
                   value="1"
                   name="is_filterable" {{ isset($attribute) && $attribute->is_filterable ? 'checked' : '' }}>
            نمایش در لیست فیلترها
        </label>
    </div>
    @if(request()->has('template') && request()->get('template') == 'additive')
        <input type="hidden" name="is_effective_at_price" value="0">
    @else
        <div class="col-lg-4 col-12">
            <label>
                <input type="hidden" name="is_effective_at_price"/>
                <input class="switch" type="checkbox"
                       value="1"
                       name="is_effective_at_price" {{ isset($attribute) && $attribute->is_effective_in_price ? 'checked' : '' }}>
                موثر در قیمت گذاری
            </label>
        </div>
    @endif
    <div class="col-lg-4 col-12">
        <label>
            <input type="hidden" name="is_important"/>
            <input class="switch" type="checkbox"
                   value="1"
                   name="is_important" {{ isset($attribute) && $attribute->is_important ? 'checked' : '' }}>
            ویژگی برجسته
        </label>
    </div>
    <div class="col-lg-4  col-12">
        <label>
            <input type="hidden" name="is_active"/>
            <input class="switch" type="checkbox"
                   value="1"
                   name="is_active" {{ isset($attribute) && $attribute->is_active ? 'checked' : '' }}>
            فعال
        </label>
    </div>
    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
