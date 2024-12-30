<form class="content row" enctype="multipart/form-data" method="POST"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ $series ? safe_route('cms.api.admin.v3.series.update', $series) : safe_route('cms.api.admin.v3.series.store') }}">
    @csrf
    @if($series)
        @method('PUT')
    @endif
    <input type="hidden" name="module" value="{{ request()->get('module') ?? 'general' }}">
    <input type="hidden" name="id" value="{{ $series?->id }}">
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="title_fa" value="{{ $series->title_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <input type="text" class="ltr english-only" name="title_en" value="{{ $series->title_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="slug" value="{{ $series->slug ?? '' }}">
            <label class="ltr">slug</label>
        </div>
    </div>
    @php
        $unique_id = create_unique_id();
    @endphp
    <div class="col-lg-4 col-12 mt-neg-7">
        @if (isset($series))
            <v-uploader :simple-uploader="true" :has-drop-zone="false"
                        uploader-text="آپلود تصویر" entity-type="{{ $series->getMorphClass() }}"
                        entity-id="{{ $series->id }}" collection-name="image" thumb-class="full-width">
            </v-uploader>
        @else
            <v-uploader :simple-uploader="true" uploader-text="آپلود تصویر"
                        unique-id="{{ $unique_id }}" collection-name="image" thumb-class="full-width">
            </v-uploader>
            <input type="hidden" name="unique_id" value="{{ $unique_id }}">
        @endif

    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>نوع</label>
            <select name="type" id="" class="select2">
                @foreach($types as $type => $persianName)
                    <option
                        value="{{ $type }}" {{ $series?->type->value == $type ? 'selected' : '' }}>{{ $persianName }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>وضعیت</label>
            <select name="status" id="" class="select2">
                @foreach($statuses as $status => $persianName)
                    <option
                        value="{{ $status }}" {{ $series?->status->value == $status ? 'selected' : '' }}>{{ $persianName }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12">
        <textarea name="description" rows="3" placeholder="توضیحات">{!! $series->description ?? '' !!}</textarea>
    </div>
    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
