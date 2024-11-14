<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ $term ? safe_route('core.term.update', $term->id) : safe_route('core.term.create') }}">
    @csrf
    <input type="hidden" name="type" value="{{ request()->get('type') }}">
    <input type="hidden" name="module" value="{{ request()->get('module') ?? 'general' }}">
    <input type="hidden" name="id" value="{{ $term?->id }}">
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $term->name_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $term->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="slug" value="{{ $term->slug ?? '' }}">
            <label class="ltr">slug</label>
        </div>
    </div>
    <div class="col-lg-8 col-12">
        <div class="input-group">
            <label for="parent">انتخاب والد</label>
            <select name="parent_id" id="parent" class="select2">
                <option value="" @if(empty($term) or is_null($term?->parent_id)) selected="selected" @endif>بدون والد
                </option>
                @foreach($terms as $parentTerm)
                    <option value="{{ $parentTerm->id }}"
                            @if($term?->parent_id == $parentTerm->id) selected="selected" @endif>{{ $parentTerm->name_fa }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-12 mt-neg-7">
            <v-uploader :simple-uploader="true" entity-type="core_terms" entity-id="{{ $term?->id }}"
                        uploader-text="آپلود تصویر" thumb-class="full-width" collection-name="image"
                        clear-media="0">
            </v-uploader>
    </div>
    <div class="col-12">
        <textarea name="content" rows="3" placeholder="توضیحات">{!! $term->content ?? '' !!}</textarea>
    </div>
    <div class="col-12">
        @php $termTypeName = ($term?->type ?? request()->get('type') == 'tag') ? 'برچسب' : 'دسته بندی'; @endphp
        <label class="ms-3">
            <input class="switch" type="checkbox" name="is_featured" @if ($term?->is_featured) checked="checked" @endif>
                @switch($term?->type)
                    @case('tag')
                    برچسب ویژه (ایجاد پیلار پیچ براساس برچسب)
                        @break
                    @case('category')
                    دسته بندی ویژه (نمایش برجسته این دسته بندی در سایت)
                        @break
                    @default
                        ویژه
                @endswitch
        </label>
    </div>
    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
