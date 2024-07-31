<form class="content row" enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form"
    action="{{ $community ? safe_route('support.community.update', $community->id) : safe_route('support.community.store') }}">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    <input type="hidden" name="backurl" value="{{ safe_route('support.community.list') }}">

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $community->name_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $community->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="slug" value="{{ $community->slug ?? '' }}">
            <label class="ltr">SLUG</label>
        </div>
    </div>
    <div class="col-12">
        <div class="input-group">
            <label for="parent">جامعه والد</label>
            <select name="parent" id="parent">
                <option value="">انتخاب کنید ...</option>
                @foreach ($selectCommunities as $id => $slug)
                    <option {{ isset($community->parent_id) && $community->parent_id == $id ? 'selected' : '' }}
                        value="{{ $id }}">{{ $slug }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12">
        <textarea name="description" rows="3" placeholder="توضیحات">{!! $community->description ?? '' !!}</textarea>
    </div>
    <div class="col-12">
        <textarea name="icon_code" rows="3" placeholder="کد آیکون">{!! $community->icon_code ?? '' !!}</textarea>
    </div>
    <div id="app" class="col-12">
        @if($community)
        <v-uploader
            :simple-uploader="true"
            uploader-text="تصویر آیکون"
            entity-type="{{ $community->getMorphClass() }}"
            collection-name="icon"
            :entity-id="{{ $community->id}}">
        </v-uploader>
        @endif

    </div>
    <div class="col-sm-8 col-12">
        <label>
            <input class="switch" type="checkbox" name="is_active"
                {{ isset($community) && $community->is_active ? 'checked' : '' }}>
            وضعیت فعال
        </label>
    </div>
    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
