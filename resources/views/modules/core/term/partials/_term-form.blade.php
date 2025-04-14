<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ $term ? safe_route('core.term.api.admin.v3.term.update', $term->id) : safe_route('core.term.api.admin.v3.term.store') }}">
    @csrf
    @method($term ? 'put' : 'post')
    @php
        $type = $term->type ?? request()->get('type');

        if ($type === 'tag') {
            $module = 'general';
        } elseif (request()->has('module')) {
            $module = request()->get('module');
        } else {
            $module = 'general';
        }
    @endphp
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="module" value="{{ $module }}">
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
    @if(($term->type ?? request()->get('type')) != 'tag')
    <div class="col-lg-8 col-12">
        <div class="input-group">
            <label>والد</label>
            <select name="parent_id" class="related_to select2-standard"
                    data-ajax_url="{{ safe_route('core.term.getForSelect', ['type' => $type, 'module' => $module, 'term_id' => $term->id ?? '' ]) }}"
                    data-placeholder="انتخاب والد">
                @if(isset($parent))
                    <option value="{{ $parent['id'] }}"
                    >{{ $parent['name_fa'] }}</option>
                @endif
            </select>
        </div>
    </div>
    @endif
    @php
        $unique_id = create_unique_id();
    @endphp
    <div class="col-lg-4 col-12 mt-neg-7">
        @if (isset($term))
            <v-uploader :simple-uploader="true" :has-drop-zone="false"
                        uploader-text="آپلود تصویر" entity-type="core_terms"
                        entity-id="{{ $term->id }}" collection-name="image" thumb-class="full-width">
            </v-uploader>
        @else
            <v-uploader :simple-uploader="true" uploader-text="آپلود تصویر"
                        unique-id="{{ $unique_id }}" collection-name="image" thumb-class="full-width">
            </v-uploader>
            <input type="hidden" name="unique_id" value="{{ $unique_id }}">
        @endif
    </div>
    <div class="col-12">
        <textarea name="content" rows="3" placeholder="توضیحات">{!! $term->content ?? '' !!}</textarea>
    </div>
    <div class="col-12">
        <label class="ms-3">
            <input class="switch" type="checkbox" name="is_featured" @if ($term?->is_featured) checked="checked" @endif>
            @php $termTypeName = $term?->type ?? request()->get('type'); @endphp
            @switch($termTypeName)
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
